<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /** Akun admin demo. Ganti password-nya sebelum dipakai di luar tugas. */
    public function run(): void
    {
        $admin = User::firstOrNew(['name' => 'admin']);
        if ($admin->exists) {
            return;
        }

        // is_admin sengaja tidak mass-assignable, jadi diisi langsung.
        $admin->forceFill(['email' => 'admin@pickbahari.local', 'password' => 'pass', 'is_admin' => true])->save();
    }
}
