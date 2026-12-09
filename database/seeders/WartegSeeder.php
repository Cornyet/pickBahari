<?php

namespace Database\Seeders;

use App\Models\Warteg;
use Illuminate\Database\Seeder;

class WartegSeeder extends Seeder
{
    /** Warteg contoh (fiktif) di sekitar Jakarta Barat. Koordinat kira-kira pusat area. */
    public function run(): void
    {
        $wartegs = [
            ['Warteg Saji Rasa', 'Kemanggisan, Jakarta Barat', 'Lauk rumahan seperti ayam goreng, sayur asem, dan tempe orek.', -6.1953, 106.7836],
            ['Warteg Porsi Harian', 'Palmerah, Jakarta Barat', 'Pilihan nasi dan lauk untuk makan siang, termasuk telur balado dan tumis kangkung.', -6.2071, 106.7969],
            ['Warteg Dapur Pagi', 'Slipi, Jakarta Barat', 'Menu sayur berkuah, lauk nabati, dan gorengan.', -6.1989, 106.7982],
            ['Warteg Sederhana Jaya', 'Tanjung Duren, Jakarta Barat', 'Buka dari pagi, andalannya rendang dan sambal terasi.', -6.1764, 106.7896],
            ['Warteg Kenyang Hemat', 'Grogol, Jakarta Barat', 'Paket hemat untuk mahasiswa dengan es teh manis.', -6.1667, 106.7903],
        ];

        foreach ($wartegs as [$name, $area, $description, $lat, $lng]) {
            // Hanya menambah yang belum ada, supaya perubahan dari admin tidak tertimpa.
            Warteg::firstOrCreate(['name' => $name], [
                'area' => $area,
                'description' => $description,
                'latitude' => $lat,
                'longitude' => $lng,
            ]);
        }
    }
}
