<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed satu akun admin dummy untuk pengujian lokal.
     *
     * Kredensial dapat ditimpa melalui env ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@isbn.local')],
            [
                'name' => env('ADMIN_NAME', 'Administrator ISBN'),
                'password' => env('ADMIN_PASSWORD', 'admin12345'),
                'role' => 'admin',
            ],
        );
    }
}
