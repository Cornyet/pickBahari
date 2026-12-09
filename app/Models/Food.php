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

    protected function casts(): array
    {
        return [
            'santan' => 'boolean',
            'veg' => 'boolean',
            'price' => 'integer',
            'spicy' => 'integer',
            'kcal' => 'integer',
        ];
    }
}

