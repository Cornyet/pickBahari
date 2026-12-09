<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wartegs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('area', 100);
            $table->string('address')->nullable();
            $table->string('description')->nullable();
            $table->string('phone', 24)->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wartegs');
    }
};
