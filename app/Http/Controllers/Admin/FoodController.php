<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Support\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** CRUD menu (tabel foods) untuk admin. */
class FoodController extends Controller
{
    public function index(Request $request)
    {
        $cat = $request->query('kategori');
        $cari = trim((string) $request->query('cari', ''));

        $foods = Food::query()
            ->when(is_string($cat) && isset(Menu::CATEGORIES[$cat]), fn ($q) => $q->where('cat', $cat))
            ->when($cari !== '', fn ($q) => $q->where('name', 'like', '%'.$cari.'%'))
            ->orderBy('cat')->orderBy('name')
            ->get();

        return view('admin.foods.index', ['foods' => $foods, 'cat' => $cat, 'cari' => $cari]);
    }

    public function create()
    {
        return view('admin.foods.form', ['food' => new Food(['spicy' => 0, 'kcal' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        $food = Food::create($data);

        return redirect()->route('admin.foods.index')->with('status', "{$food->name} ditambahkan ke menu.");
    }

    public function edit(Food $food)
    {
        return view('admin.foods.form', ['food' => $food]);
    }

    public function update(Request $request, Food $food)
    {
        // Slug sengaja tidak diubah: dipakai untuk foto, tautan menu, favorit, dan isi piring.
        $food->update($this->validated($request, $food));

        return redirect()->route('admin.foods.index')->with('status', "{$food->name} diperbarui.");
    }

    public function destroy(Food $food)
    {
        $food->delete();

        return redirect()->route('admin.foods.index')->with('status', "{$food->name} dihapus dari menu.");
    }

    private function validated(Request $request, ?Food $food = null): array
    {
        $nutrients = array_fill_keys(Food::NUTRIENTS, 'required|numeric|min:0|max:99999');

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:100', Rule::unique('foods', 'name')->ignore($food)],
            'description' => 'nullable|string|max:255',
            'cat'    => ['required', Rule::in(array_keys(Menu::CATEGORIES))],
            'price'  => 'required|integer|min:0|max:1000000',
            'taste'  => ['required', Rule::in(Food::TASTES)],
            'spicy'  => 'required|integer|min:0|max:3',
            'kcal'   => 'required|integer|min:0|max:5000',
            'santan' => 'boolean',
            'veg'    => 'boolean',
            'featured' => 'boolean',
            ...$nutrients,
        ], [
            'name.unique' => 'Sudah ada menu dengan nama ini.',
        ]);

        // Checkbox yang tidak dicentang tidak terkirim sama sekali.
        $data['santan'] = $request->boolean('santan');
        $data['veg'] = $request->boolean('veg');
        $data['featured'] = $request->boolean('featured');

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        for ($i = 2; Food::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
