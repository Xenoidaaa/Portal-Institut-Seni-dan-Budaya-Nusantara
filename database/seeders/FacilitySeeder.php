<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed fasilitas kampus beserta foto publiknya.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Galeri Kampus',
                'location' => 'Gedung Utama, Lantai 1',
                'description' => 'Ruang pamer berstandar museum seluas 1.200 m² untuk pameran tetap dan bienale.',
                'image_path' => 'images/facility-galeri.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Studio Lukis',
                'location' => 'Gedung Seni Rupa, Lantai 2',
                'description' => 'Studio pencahayaan utara untuk karya kanvas format besar dan eksperimen pigmen.',
                'image_path' => 'images/facility-studio-lukis.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Teater Pertunjukan',
                'location' => 'Gedung Pertunjukan ISBN',
                'description' => 'Gedung pertunjukan berkapasitas 450 kursi dengan tata akustik dan panggung modular.',
                'image_path' => 'images/facility-teater.jpg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Studio Rekaman',
                'location' => 'Gedung Musik, Lantai 1',
                'description' => 'Ruang rekam akustik kedap suara untuk ansambel gamelan dan musik eksperimental.',
                'image_path' => 'images/facility-studio-rekaman.jpg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Bengkel Kriya',
                'location' => 'Gedung Kriya, Lantai Dasar',
                'description' => 'Bengkel terpadu dengan tungku keramik, alat tenun ATBM, dan perangkat ukir kayu.',
                'image_path' => 'images/facility-bengkel-kriya.jpg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Perpustakaan Seni',
                'location' => 'Gedung Arsip & Perpustakaan, Lantai 3',
                'description' => 'Koleksi 28.000 monograf seni, arsip katalog pameran, dan manuskrip budaya.',
                'image_path' => 'images/facility-perpustakaan.jpg',
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }
}
