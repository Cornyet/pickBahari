<?php

namespace App\Http\Controllers;

use App\Support\BranchCatalog;
use App\Support\Menu;
use App\Support\Plate;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class RandomizeController extends Controller
{
    private const SLOTS = [
        'lauk'   => 'Lauk Utama',
        'sayur'  => 'Sayur',
        'sambal' => 'Sambal',
    ];

    public function show()
    {
        $pref = session('pref');
        $ids = session('random.result', []);
        $result = [];
        foreach ($ids as $slot => $id) {
            $result[$slot] = Menu::find($id);
        }
        $result = array_filter($result);

        $nasi = Menu::ricePrice();
        $total = $nasi + collect($result)->sum('price');

        return view('random', [
            'pref'   => $pref,
            'slots'  => self::SLOTS,
            'result' => $result,
            'locks'  => session('random.locks', []),
            'nasi'   => $nasi,
            'total'  => $total,
            'budget' => $pref['budget'],
        ]);
    }

    public function spin(Request $request)
    {
        $pref = session('pref');
        $budget = $request->validate([
            'budget' => 'sometimes|required|in:'.implode(',', array_keys(Menu::BUDGETS)),
        ])['budget'] ?? $pref['budget'];
        $pref['budget'] = (int) $budget;

        $current = (array) $request->input('current', []);
        $lockInput = (array) $request->input('lock', []);

        $eligible = Menu::eligible($pref)->filter(fn ($item) => Menu::isAvailable($item));
        $locks = [];
        $fixed = [];
        foreach (array_keys(self::SLOTS) as $slot) {
            $id = $current[$slot] ?? null;
            $allowedCategories = $slot === 'lauk' ? ['hewani', 'nabati'] : [$slot];
            if (is_string($id) && !empty($lockInput[$slot]) && in_array($eligible->get($id)['cat'] ?? null, $allowedCategories, true)) {
                $locks[$slot] = true;
                $fixed[$slot] = $id;
            }
        }

        session([
            'pref.budget' => $pref['budget'],
            'random.result' => $this->pick($pref, $fixed),
            'random.locks'  => $locks,
        ]);

        return redirect()->route('random.show');
    }

    public function addToPlate()
    {
        $ids = session('random.result', []);
        if (!$ids) {
            return redirect()->route('random.show')->with('error', 'Acak lauk dulu sebelum menambahkannya.');
        }

        $slugs = array_unique(['nasi-putih', ...array_values($ids)]);
        $branch = Plate::warteg();
        $unavailable = $branch
            ? BranchCatalog::unavailable($branch->id, $slugs)->isNotEmpty()
            : collect($slugs)->contains(fn ($slug) => Menu::find($slug) === null);
        if ($unavailable) {
            return back()->with('error', 'Ada lauk yang habis di cabang ini. Acak ulang atau ganti warteg.');
        }

        $capped = false;
        foreach ($slugs as $slug) {
            if (!Plate::add($slug)) {
                $capped = true;
            }
        }

        return redirect()->route('plate.show')->with('status', $capped
            ? 'Hasil acakan ditambahkan. Lauk yang sudah 30 porsi tetap pada batasnya.'
            : 'Hasil acakan ditambahkan ke keranjang.');
    }

    /** Pilih kombinasi acak yang muat di budget, boleh ada slot yang dikunci. */
    private function pick(array $pref, array $fixed): array
    {
        $budget = $pref['budget'] - Menu::ricePrice();
        $eligible = Menu::eligible($pref)->filter(fn ($item) => Menu::isAvailable($item));

        $pools = [
            'lauk'   => $eligible->whereIn('cat', ['hewani', 'nabati'])->values()->all(),
            'sayur'  => $eligible->where('cat', 'sayur')->values()->all(),
            'sambal' => $eligible->where('cat', 'sambal')->values()->all(),
        ];

        $pools = array_filter($pools, fn ($pool) => $pool !== []);
        $fixedCost = collect($fixed)->sum(fn ($id) => Menu::find($id)['price'] ?? 0);

        for ($try = 0; $try < 300; $try++) {
            $pick = $fixed;
            $total = $fixedCost;
            foreach ($pools as $slot => $pool) {
                if (! isset($pick[$slot])) {
                    $item = $this->weighted($pool, $pref['taste']);
                    $pick[$slot] = $item['id'];
                    $total += $item['price'];
                }
            }
            if ($total <= $budget) {
                return $pick;
            }
        }

        // Fallback: ambil yang termurah untuk slot yang tidak dikunci.
        $pick = $fixed;
        foreach ($pools as $slot => $pool) {
            if (! isset($pick[$slot])) {
                $pick[$slot] = collect($pool)->sortBy('price')->first()['id'];
            }
        }

        return $pick;
    }

    /** Item yang cocok dengan rasa pilihan punya peluang lebih besar. */
    private function weighted(array $pool, string $taste): array
    {
        $bag = [];
        foreach ($pool as $item) {
            $times = $item['taste'] === $taste ? 3 : 1;
            for ($i = 0; $i < $times; $i++) {
                $bag[] = $item;
            }
        }

        return Arr::random($bag);
    }
}
