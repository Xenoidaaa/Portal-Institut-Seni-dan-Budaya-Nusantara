<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kredensial Admin Awal
    |--------------------------------------------------------------------------
    |
    | Dibaca oleh AdminUserSeeder. Nilai default hanya untuk pengembangan lokal;
    | pada produksi set ADMIN_EMAIL dan ADMIN_PASSWORD melalui Environment
    | Variables (Vercel) dengan kata sandi yang kuat dan unik.
    |
    */

    'name' => env('ADMIN_NAME', 'Administrator ISBN'),
    'email' => env('ADMIN_EMAIL', 'admin@isbn.local'),
    'password' => env('ADMIN_PASSWORD', 'admin12345'),

];
