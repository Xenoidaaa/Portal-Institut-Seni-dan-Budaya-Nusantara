<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed seluruh data awal portal secara modular dan idempoten.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ExhibitionSeeder::class,
            ArtworkSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
