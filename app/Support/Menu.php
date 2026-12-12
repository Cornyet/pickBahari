<?php

namespace App\Support;

use App\Models\Food;
use Illuminate\Support\Collection;


class Menu
{
    public const CATEGORIES = [
        'paket'    => 'Paket Nasi',
        'nasi'     => 'Nasi',
        'hewani'   => 'Lauk Hewani',
        'nabati'   => 'Lauk Nabati',
        'sayur'    => 'Sayuran',
        'gorengan' => 'Gorengan',
        'minuman'  => 'Minuman',
        'sambal'   => 'Sambal',
    ];

    public const BG = [
        'hewani' => '#FDEBC8', 'nabati' => '#F3E7C9', 'sayur' => '#E6F2E6',
        'gorengan' => '#FBE9E4', 'minuman' => '#E4F0F5', 'sambal' => '#FBE0DA',
    ];

    public const TASTES = [
        'pedas' => ['label' => 'Pedas', 'desc' => 'Sambal nampol, bikin nagih', 'emoji' => '🌶️'],
        'gurih' => ['label' => 'Gurih', 'desc' => 'Ayam goreng, tempe, tahu',   'emoji' => '🍗'],
        'manis' => ['label' => 'Manis', 'desc' => 'Bacem, semur, kecap',        'emoji' => '🍯'],
    ];

    public const PANTANG = [
        'bebas'        => ['label' => 'Bebas',        'desc' => 'Semua boleh, gas!',           'emoji' => '😋'],
        'tanpa_santan' => ['label' => 'Tanpa Santan', 'desc' => 'Aman buat perut & kolesterol', 'emoji' => '🥥'],
        'vegetarian'   => ['label' => 'Vegetarian',   'desc' => 'Tanpa daging & ikan',         'emoji' => '🥬'],
    ];

    public const BUDGETS = [
        15000 => ['label' => 'Hemat',  'desc' => 'Sampai Rp15.000', 'emoji' => '🪙'],
        25000 => ['label' => 'Sedang', 'desc' => 'Sampai Rp25.000', 'emoji' => '💵'],
        40000 => ['label' => 'Santai', 'desc' => 'Sampai Rp40.000', 'emoji' => '💰'],
    ];

    public static function all(bool $useBranch = true): Collection
    {
        return BranchCatalog::catalog($useBranch ? Plate::warteg()?->id : null)->with('sourceFood')->orderBy('id')->get()
            ->map(fn (Food $food) => self::item($food))
            ->keyBy('id');
    }

    public static function find(string $id): ?array
    {
        $food = Food::query()->with('sourceFood')->where('slug', $id)->first();

        return $food ? self::item($food) : null;
    }

    private static function item(Food $food): array
    {
        return [
            ...$food->only(['name', 'description', 'featured', 'image_path', 'nutrition_source', 'warteg_id', 'source_food_id', 'cat', 'price', 'taste', 'santan', 'veg', 'spicy', 'kcal', ...Food::NUTRIENTS]),
            'id' => $food->slug,
            'food_id' => $food->id,
            'image_slug' => $food->sourceFood?->slug ?? $food->slug,
            'bg' => self::BG[$food->cat] ?? '#f4f0e8',
        ];
    }

    public static function isAvailable(array $item): bool
    {
        $branch = Plate::warteg();
        if (!$branch) {
            return true;
        }

        $overrides = once(fn () => BranchCatalog::overrides($branch->id));
        $override = $overrides->get($item['food_id'] ?? null);

        return (!$item['warteg_id'] || (int) $item['warteg_id'] === $branch->id)
            && ($override === null || ($override->is_available && $override->removed_at === null));
    }

    /** Menu unggulan (diatur admin), urut sesuai id. */
    public static function featured(): Collection
    {
        return self::all()->where('featured', true);
    }

    /** Harga satu porsi nasi putih, dipakai sebagai dasar piring acak. */
    public static function ricePrice(): int
    {
        return (int) (self::find('nasi-putih')['price'] ?? 4000);
    }

    public static function rp(int|float $n): string
    {
        return 'Rp' . number_format($n, 0, ',', '.');
    }

    /** Menu yang lolos pantangan pengguna. */
    public static function eligible(array $pref, bool $useBranch = true): Collection
    {
        return self::all($useBranch)->filter(function ($i) use ($pref) {
            return match ($pref['pantang'] ?? 'bebas') {
                'tanpa_santan' => ! $i['santan'],
                'vegetarian'   => $i['veg'],
                default        => true,
            };
        });
    }

    public static function quizChoices(array $pref, ?string $appetite): Collection
    {
        $eligible = self::eligible($pref, false)->filter(fn ($food) => $food['price'] <= ($pref['budget'] ?? 25000));
        $sides = ['hewani', 'nabati', 'sayur', 'gorengan'];
        $items = $eligible->whereIn('cat', match ($appetite) {
            'full' => ['paket'],
            'drink' => ['minuman'],
            default => $sides,
        });

        if ($items->isEmpty() && $appetite === 'full') {
            $items = $eligible->whereIn('cat', $sides);
        }

        return $items->sortBy([
            fn ($a, $b) => ($b['taste'] === ($pref['taste'] ?? '')) <=> ($a['taste'] === ($pref['taste'] ?? '')),
            ['price', 'asc'],
        ])->take(4)->values();
    }

    /** Rekomendasi lauk & sayur + persentase kecocokan. */
    public static function recommend(array $pref, int $limit = 6): Collection
    {
        $budget = (int) ($pref['budget'] ?? 25000);

        return self::eligible($pref)
            ->whereIn('cat', ['hewani', 'nabati', 'sayur'])
            ->filter(fn ($i) => $i['price'] <= max($budget - 4000, 4000))
            ->map(function ($i) use ($pref, $budget) {
                $score = 55
                    + ($i['taste'] === ($pref['taste'] ?? '') ? 35 : 0)
                    + (int) round(9 * max(0, 1 - $i['price'] / $budget));
                $i['match'] = min(99, $score);

                return $i;
            })
            ->sortBy([['match', 'desc'], ['name', 'asc']])
            ->take($limit)
            ->values();
    }
}
