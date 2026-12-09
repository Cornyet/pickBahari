<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('cat', 24);
            $table->unsignedInteger('price');
            $table->string('taste', 24);
            $table->boolean('santan');
            $table->boolean('veg');
            $table->unsignedTinyInteger('spicy');
            $table->unsignedSmallInteger('kcal');

            foreach (['protein_g', 'carbs_g', 'fat_g', 'fiber_g', 'sodium_mg', 'potassium_mg', 'calcium_mg', 'iron_mg'] as $nutrient) {
                $table->decimal($nutrient, 7, 2)->unsigned();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};

