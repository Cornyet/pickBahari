<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\User;
use App\Models\Warteg;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerAdminSeeder extends Seeder
{
    public function run(): void
    {
        $demo = [
            ['admin1', 'Warteg Bahari Kemanggisan', 'Kemanggisan, Jakarta Barat', -6.195, 106.784, ['telur-balado', 'paket-nasi-rendang']],
            ['admin2', 'Warteg Bahari Tanjung Duren', 'Tanjung Duren, Jakarta Barat', -6.179, 106.785, ['nasi-ayam-goreng', 'tumis-kangkung']],
            ['admin3', 'Warteg Bahari Kebon Jeruk', 'Kebon Jeruk, Jakarta Barat', -6.189, 106.768, ['tempe-orek', 'capcay']],
        ];

        foreach ($demo as [$username, $name, $area, $latitude, $longitude, $soldOut]) {
            $warteg = Warteg::firstOrCreate(['name' => $name], compact('area', 'latitude', 'longitude'));
            $admin = User::firstOrNew(['name' => $username]);
            if (!$admin->exists) {
                $admin->forceFill([
                    'email' => $username.'@mitra.pickbahari.local',
                    'password' => 'pass',
                    'is_admin' => true,
                    'warteg_id' => $warteg->id,
                ])->save();
            }

            $ids = Food::whereIn('slug', $soldOut)->pluck('id');
            DB::table('food_warteg')->upsert($ids->map(fn ($id) => [
                'food_id' => $id, 'warteg_id' => $warteg->id, 'is_available' => false,
            ])->all(), ['food_id', 'warteg_id'], ['food_id']);
        }

        User::query()->where('name', 'admin')->where('is_admin', true)->whereNull('warteg_id')
            ->update(['warteg_id' => Warteg::where('name', 'Warteg Saji Rasa')->value('id')]);
    }
}
