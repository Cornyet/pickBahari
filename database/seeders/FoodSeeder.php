<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        // 1 porsi. Angka contoh untuk demo, tanpa pengukuran laboratorium.
        // Protein, karbohidrat, lemak, serat (g); natrium, kalium, kalsium, zat besi (mg).
        $foods = [
            ['Paket Nasi Rendang', 'paket', 22000, 'gurih', true, false, 1, 640, [27, 62, 31, 5, 850, 530, 90, 4.1]],
            ['Paket Nasi Telur Balado', 'paket', 14000, 'pedas', false, false, 2, 460, [16, 60, 16, 4, 535, 320, 60, 2.1]],
            ['Paket Nasi Tempe Orek', 'paket', 12000, 'manis', false, true, 0, 420, [15, 66, 12, 6, 450, 410, 115, 2.6]],
            ['Tahu Goreng Bumbu Kuning', 'nabati', 4000, 'gurih', false, true, 0, 110, [8, 6, 6, 1, 190, 125, 65, 1.1]],
            ['Es Jeruk Nipis', 'minuman', 4500, 'manis', false, true, 0, 65, [0, 16, 0, 0, 5, 70, 15, 0.1]],
            ['Nasi Ayam Goreng', 'paket', 18000, 'gurih', false, false, 1, 560, [30, 61, 21, 3, 700, 400, 45, 2]],
            ['Nasi Putih', 'nasi', 4000, 'tawar', false, true, 0, 200, [4, 44, 1, 1, 3, 35, 12, .3]],
            ['Ayam Goreng Kremes', 'hewani', 12000, 'gurih', false, false, 0, 260, [22, 10, 15, 1, 540, 260, 28, 1.4]],
            ['Ayam Bakar Madu',    'hewani', 12000, 'manis', false, false, 0, 240, [21, 14, 11, 0, 490, 250, 22, 1.2]],
            ['Ikan Kembung Bakar', 'hewani', 10000, 'gurih', false, false, 1, 180, [23, 2, 9, 0, 365, 320, 45, 1.6]],
            ['Telur Balado',       'hewani',  6000, 'pedas', false, false, 3, 150, [7, 6, 11, 1, 340, 140, 35, 1.2]],
            ['Telur Dadar',        'hewani',  4000, 'gurih', false, false, 0, 120, [7, 2, 9, 0, 230, 100, 35, 1.1]],
            ['Ati Ampela Pedas',   'hewani',  5000, 'pedas', false, false, 2, 150, [15, 5, 8, 1, 430, 210, 22, 3.2]],
            ['Semur Ayam',         'hewani', 11000, 'manis', false, false, 0, 230, [19, 14, 11, 1, 510, 280, 35, 1.6]],
            ['Opor Ayam',          'hewani', 11000, 'gurih', true,  false, 0, 280, [19, 9, 19, 1, 500, 250, 38, 1.6]],
            ['Rendang Daging',     'hewani', 15000, 'gurih', true,  false, 2, 310, [21, 7, 22, 2, 520, 350, 32, 3.1]],

            ['Tempe Orek',         'nabati',  4000, 'manis', false, true,  1, 140, [8, 13, 6, 3, 300, 230, 54, 1.5]],
            ['Tahu Bacem',         'nabati',  3000, 'manis', false, true,  0, 110, [7, 9, 5, 1, 270, 130, 90, 1.4]],
            ['Tahu Isi',           'nabati',  3000, 'gurih', false, true,  1, 130, [6, 13, 6, 2, 270, 150, 65, 1.3]],
            ['Perkedel Kentang',   'nabati',  3000, 'gurih', false, true,  0, 120, [3, 17, 5, 2, 230, 280, 18, 0.7]],

            ['Tumis Kangkung',     'sayur',   5000, 'pedas', false, true,  2,  70, [3, 6, 4, 3, 275, 310, 90, 1.8]],
            ['Sayur Lodeh',        'sayur',   5000, 'gurih', true,  true,  0, 130, [3, 11, 8, 3, 290, 250, 45, 1.1]],
            ['Capcay',             'sayur',   6000, 'gurih', false, true,  0,  90, [3, 12, 3, 4, 300, 300, 48, 1.0]],
            ['Terong Balado',      'sayur',   5000, 'pedas', false, true,  3, 110, [2, 10, 7, 4, 300, 230, 20, 0.7]],
            ['Sayur Asem',         'sayur',   4000, 'gurih', false, true,  0,  60, [2, 11, 1, 3, 260, 230, 33, 0.8]],

            ['Bakwan Sayur',       'gorengan', 2000, 'gurih', false, true, 0, 120, [3, 16, 5, 2, 245, 150, 24, 1.0]],
            ['Pisang Goreng',      'gorengan', 2000, 'manis', false, true, 0, 150, [2, 25, 5, 2, 105, 260, 12, 0.5]],
            ['Tempe Mendoan',      'gorengan', 3000, 'gurih', false, true, 0, 130, [7, 11, 7, 2, 250, 170, 45, 1.1]],

            ['Es Teh Manis',       'minuman', 3000, 'manis', false, true, 0, 80, [0, 20, 0, 0, 8, 30, 4, 0]],
            ['Teh Tawar Hangat',   'minuman', 2000, 'tawar', false, true, 0,  0, [0, 0, 0, 0, 3, 22, 2, 0]],
            ['Es Jeruk',           'minuman', 4000, 'manis', false, true, 0, 90, [1, 22, 0, 1, 10, 220, 20, 0.2]],

            ['Sambal Terasi',      'sambal',  1000, 'pedas', false, false, 3, 20, [1, 3, 1, 1, 170, 55, 9, 0.3]],
            ['Sambal Ijo',         'sambal',  1000, 'pedas', false, true,  2, 20, [0, 3, 1, 1, 140, 55, 7, 0.3]],
            ['Sambal Kecap',       'sambal',  1000, 'manis', false, true,  1, 25, [0, 6, 0, 0, 160, 45, 6, 0.2]],
        ];

        // Menu unggulan contoh: tampil di beranda dan paling atas di katalog. Bisa diubah lewat /admin/menu.
        // Nama tampilan boleh beda dari nama asal slug, misalnya "Orek Tempe" tetap memakai slug tempe-orek.
        $demo = [
            'nasi-ayam-goreng' => ['Nasi Ayam Goreng', 'Nasi putih, ayam goreng gurih, sambal, dan lalapan.'],
            'telur-balado'     => ['Telur Balado', 'Telur rebus dengan sambal balado merah yang pedas gurih.'],
            'tempe-orek'       => ['Orek Tempe', 'Tempe iris dengan kecap manis dan bumbu gurih.'],
            'es-teh-manis'     => ['Es Teh Manis', 'Teh seduh dingin dengan gula dan es batu.'],
        ];

        $rows = [];
        foreach ($foods as [$name, $cat, $price, $taste, $santan, $veg, $spicy, $kcal, $nutrition]) {
            $slug = Str::slug($name);
            $rows[] = [
                'slug' => $slug,
                'name' => $demo[$slug][0] ?? $name,
                'description' => $demo[$slug][1] ?? null,
                'featured' => isset($demo[$slug]),
                'cat' => $cat,
                'price' => $price,
                'taste' => $taste,
                'santan' => $santan,
                'veg' => $veg,
                'spicy' => $spicy,
                'kcal' => $kcal,
                ...array_combine(Food::NUTRIENTS, $nutrition),
            ];
        }

        // Menambah data demo yang belum ada sambil menjaga perubahan dari phpMyAdmin.
        Food::query()->upsert($rows, ['slug'], ['slug']);
    }
}
