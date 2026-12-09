<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Teks yang dulu ditulis langsung di view, sekarang disimpan di database supaya bisa diubah admin. */
    private const DEMO = [
        'nasi-ayam-goreng' => 'Nasi putih, ayam goreng gurih, sambal, dan lalapan.',
        'telur-balado'     => 'Telur rebus dengan sambal balado merah yang pedas gurih.',
        'tempe-orek'       => 'Tempe iris dengan kecap manis dan bumbu gurih.',
        'es-teh-manis'     => 'Teh seduh dingin dengan gula dan es batu.',
    ];

    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->string('description')->nullable()->after('name');
            $table->boolean('featured')->default(false)->after('description');
        });

        foreach (self::DEMO as $slug => $description) {
            DB::table('foods')->where('slug', $slug)->update(['description' => $description, 'featured' => true]);
        }
        // Nama tampilan yang dulu dipaksa di view. Hanya diganti kalau belum pernah diubah.
        DB::table('foods')->where('slug', 'tempe-orek')->where('name', 'Tempe Orek')->update(['name' => 'Orek Tempe']);
    }

    public function down(): void
    {
        DB::table('foods')->where('slug', 'tempe-orek')->where('name', 'Orek Tempe')->update(['name' => 'Tempe Orek']);

        Schema::table('foods', function (Blueprint $table) {
            $table->dropColumn(['description', 'featured']);
        });
    }
};
