<?php

namespace App\Support;

use App\Models\Food;
use App\Models\Warteg;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BranchCatalog
{
    public static function catalog(?int $branchId): Builder
    {
        $query = Food::query();
        if ($branchId === null) {
            return $query->whereNull('source_food_id')->where(function (Builder $query) {
                $query->whereNull('warteg_id')->orWhere(function (Builder $owned) {
                    $owned->whereIn('warteg_id', Warteg::open()->select('id'))->whereNotExists(
                        DB::table('food_warteg')->whereColumn('food_id', 'foods.id')
                            ->whereColumn('food_warteg.warteg_id', 'foods.warteg_id')->whereNotNull('removed_at')
                    );
                });
            });
        }

        return self::forBranch($branchId)->whereNotIn('id', DB::table('food_warteg')
            ->where('warteg_id', $branchId)->whereNotNull('removed_at')->select('food_id'));
    }

    public static function forBranch(int $branchId): Builder
    {
        return Food::query()->where(fn (Builder $query) => $query->whereNull('warteg_id')->orWhere('warteg_id', $branchId));
    }

    public static function unavailable(int $branchId, array $slugs): Collection
    {
        if ($slugs === []) {
            return collect();
        }

        $available = self::forBranch($branchId)
            ->whereIn('slug', $slugs)
            ->whereNotIn('id', DB::table('food_warteg')->where('warteg_id', $branchId)
                ->where(fn ($query) => $query->where('is_available', false)->orWhereNotNull('removed_at'))
                ->select('food_id'))
            ->pluck('slug')->all();

        return collect($slugs)->diff($available)->values();
    }

    public static function overrides(int $branchId): Collection
    {
        return DB::table('food_warteg')->where('warteg_id', $branchId)->get()->keyBy('food_id');
    }

    public static function set(int $branchId, int $foodId, array $values): void
    {
        DB::table('food_warteg')->upsert(
            [['food_id' => $foodId, 'warteg_id' => $branchId, ...$values]],
            ['food_id', 'warteg_id'],
            array_keys($values),
        );
    }

    public static function foodNames(Collection $slugs): Collection
    {
        $names = Food::whereIn('slug', $slugs)->pluck('name', 'slug');

        return $slugs->map(fn (string $slug) => $names[$slug] ?? $slug);
    }
}
