<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('warteg_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('foods', function (Blueprint $table) {
            $table->foreignId('warteg_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('source_food_id')->nullable()->constrained('foods')->nullOnDelete();
            $table->string('image_path')->nullable();
            $table->string('nutrition_source', 16)->default('seed');
            $table->unique(['warteg_id', 'source_food_id']);
        });

        Schema::create('food_warteg', function (Blueprint $table) {
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->foreignId('warteg_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_available')->default(true);
            $table->timestamp('removed_at')->nullable();
            $table->primary(['food_id', 'warteg_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_warteg');
        Schema::table('foods', function (Blueprint $table) {
            $table->dropUnique(['warteg_id', 'source_food_id']);
            $table->dropConstrainedForeignId('source_food_id');
            $table->dropConstrainedForeignId('warteg_id');
            $table->dropColumn(['image_path', 'nutrition_source']);
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('warteg_id'));
    }
};
