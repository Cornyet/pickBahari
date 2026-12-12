<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    public const NUTRIENTS = [
        'protein_g', 'carbs_g', 'fat_g', 'fiber_g',
        'sodium_mg', 'potassium_mg', 'calcium_mg', 'iron_mg',
    ];

    protected $table = 'foods';

    public $timestamps = false;

    protected $fillable = [
        'slug', 'name', 'description', 'featured', 'warteg_id', 'source_food_id', 'image_path', 'nutrition_source', 'cat', 'price', 'taste', 'santan', 'veg', 'spicy', 'kcal', ...self::NUTRIENTS,
    ];

    public function sourceFood(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(self::class, 'source_food_id');
    }

    public const TASTES = ['gurih', 'pedas', 'manis', 'tawar'];

    protected function casts(): array
    {
        return [
            'santan' => 'boolean',
            'featured' => 'boolean',
            'veg' => 'boolean',
            'price' => 'integer',
            'spicy' => 'integer',
            'kcal' => 'integer',
        ];
    }
}

