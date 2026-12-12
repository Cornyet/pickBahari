<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Support\BranchCatalog;
use App\Support\Menu;
use App\Support\NutritionEstimator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $branchId = (int) $request->user()->warteg_id;
        $cat = $request->query('kategori');
        $cari = trim((string) $request->query('cari', ''));
        $removed = $request->boolean('terhapus');
        $overrides = BranchCatalog::overrides($branchId);
        $replacedIds = Food::where('warteg_id', $branchId)->whereNotNull('source_food_id')->pluck('source_food_id');

        $foods = BranchCatalog::forBranch($branchId)->with('sourceFood')
            ->whereNotIn('id', $replacedIds)
            ->when(is_string($cat) && isset(Menu::CATEGORIES[$cat]), fn ($q) => $q->where('cat', $cat))
            ->when($cari !== '', fn ($q) => $q->where('name', 'like', '%'.$cari.'%'))
            ->orderBy('name')->get()
            ->filter(fn ($food) => $removed === ($overrides->get($food->id)?->removed_at !== null));

        return view('admin.foods.index', compact('foods', 'cat', 'cari', 'removed', 'overrides'));
    }

    public function create()
    {
        return view('admin.foods.form', ['food' => new Food(['spicy' => 0])]);
    }

    public function store(Request $request, NutritionEstimator $estimator)
    {
        $branchId = (int) $request->user()->warteg_id;
        $data = $this->validated($request, $estimator);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['warteg_id'] = $branchId;
        $this->saveWithImage($request, new Food, $data, $branchId);

        return redirect()->route('admin.foods.index')->with('status', 'Menu ditambahkan.');
    }

    public function edit(Request $request, Food $food)
    {
        $this->activeFood($request, $food);

        return view('admin.foods.form', ['food' => $food]);
    }

    public function update(Request $request, Food $food, NutritionEstimator $estimator)
    {
        $branchId = $this->activeFood($request, $food);
        $data = $this->validated($request, $estimator, $food);
        $this->saveWithImage($request, $food, $data, $branchId);

        return redirect()->route('admin.foods.index')->with('status', 'Menu diperbarui untuk cabangmu.');
    }

    public function destroy(Request $request, Food $food)
    {
        $branchId = $this->activeFood($request, $food);
        BranchCatalog::set($branchId, $food->id, ['removed_at' => now()]);

        return redirect()->route('admin.foods.index')->with([
            'status' => "{$food->name} dikeluarkan dari menu cabangmu.",
            'undo_food' => $food->id,
        ]);
    }

    public function restore(Request $request, Food $food)
    {
        $branchId = $this->scopedFood($request, $food);
        abort_if(Food::where('warteg_id', $branchId)->where('source_food_id', $food->id)->exists(), 404);
        BranchCatalog::set($branchId, $food->id, ['removed_at' => null]);

        return redirect()->route('admin.foods.index')->with('status', "{$food->name} dipulihkan.");
    }

    public function stock(Request $request, Food $food)
    {
        $branchId = $this->activeFood($request, $food);
        $data = $request->validate(['available' => 'required|boolean']);
        BranchCatalog::set($branchId, $food->id, ['is_available' => (bool) $data['available']]);

        return back()->with('status', "Stok {$food->name} diperbarui.");
    }

    private function scopedFood(Request $request, Food $food): int
    {
        $branchId = (int) $request->user()->warteg_id;
        abort_if($food->warteg_id && (int) $food->warteg_id !== $branchId, 404);

        return $branchId;
    }

    private function activeFood(Request $request, Food $food): int
    {
        $branchId = $this->scopedFood($request, $food);
        abort_unless(BranchCatalog::catalog($branchId)->whereKey($food->id)->exists(), 404);

        return $branchId;
    }

    private function validated(Request $request, NutritionEstimator $estimator, ?Food $food = null): array
    {
        $nutrients = array_fill_keys(Food::NUTRIENTS, 'exclude_unless:nutrition_manual,1|required|numeric|min:0|max:99999');
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'cat' => ['required', Rule::in(array_keys(Menu::CATEGORIES))],
            'price' => 'required|integer|min:0|max:1000000',
            'taste' => ['required', Rule::in(Food::TASTES)],
            'spicy' => 'required|integer|min:0|max:3',
            'nutrition_manual' => 'nullable|boolean',
            'kcal' => 'exclude_unless:nutrition_manual,1|required|integer|min:0|max:5000',
            'santan' => 'boolean',
            'veg' => 'boolean',
            'featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096|dimensions:max_width=4000,max_height=4000',
            ...$nutrients,
        ]);

        $manual = $request->boolean('nutrition_manual');
        unset($data['image'], $data['nutrition_manual']);
        $data['santan'] = $request->boolean('santan');
        $data['veg'] = $request->boolean('veg');
        $data['featured'] = $request->boolean('featured');

        if ($manual) {
            return [...$data, 'nutrition_source' => 'manual'];
        }

        if ($food && $food->nutrition_source !== 'manual' && $food->cat === $data['cat']
            && $food->name === $data['name'] && $food->description === ($data['description'] ?? null)) {
            return $data;
        }

        return [...$data, ...$estimator->estimate($data)];
    }

    private function saveWithImage(Request $request, Food $food, array $data, int $branchId): void
    {
        $upload = $request->file('image');
        $path = $upload?->store('menu-photos', 'local');
        abort_if($upload && !$path, 500, 'Foto gagal disimpan.');
        if ($path) {
            $data['image_path'] = $path;
        }

        try {
            DB::transaction(function () use ($food, $data, $branchId) {
                if ($food->exists && !$food->warteg_id) {
                    $copy = $food->replicate();
                    $copy->fill($data)->forceFill([
                        'slug' => $this->uniqueSlug($data['name']),
                        'warteg_id' => $branchId,
                        'source_food_id' => $food->id,
                    ])->save();
                    $available = BranchCatalog::overrides($branchId)->get($food->id)?->is_available ?? true;
                    BranchCatalog::set($branchId, $copy->id, ['is_available' => (bool) $available]);
                    BranchCatalog::set($branchId, $food->id, ['removed_at' => now()]);
                } else {
                    $food->fill($data)->save();
                }
            });
        } catch (Throwable $error) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $error;
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        for ($suffix = 2; Food::where('slug', $slug)->exists(); $suffix++) {
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }
}
