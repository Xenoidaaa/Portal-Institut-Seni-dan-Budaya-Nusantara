<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed satu akun admin dummy untuk pengujian lokal.
     *
     * Kredensial dibaca dari config/admin.php (dapat ditimpa melalui env
     * ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => config('admin.name'),
                'password' => config('admin.password'),
                'role' => 'admin',
            ],
        );
    }
}
