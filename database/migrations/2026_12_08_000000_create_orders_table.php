<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 16)->unique();
            $table->string('name', 100);
            $table->string('phone', 24);
            $table->string('fulfillment', 12)->default('pickup'); // pickup | delivery
            $table->string('address')->nullable();
            $table->string('note', 120)->nullable();
            $table->string('portion', 12)->nullable();
            $table->string('payment', 16)->default('tunai');
            $table->json('items');
            $table->unsignedInteger('total');
            $table->string('status', 16)->default('tercatat')->index(); // tercatat > diproses > siap > selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
