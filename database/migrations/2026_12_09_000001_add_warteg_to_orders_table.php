<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Nama disalin supaya riwayat pesanan tetap terbaca walau wartegnya dihapus.
            $table->foreignId('warteg_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('warteg_name', 100)->nullable()->after('warteg_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('warteg_id');
            $table->dropColumn('warteg_name');
        });
    }
};
