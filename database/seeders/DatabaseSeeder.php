<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(FoodSeeder::class);
        $this->call(WartegSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(PartnerAdminSeeder::class);
    }
}
