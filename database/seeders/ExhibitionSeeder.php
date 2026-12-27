<?php

namespace Database\Seeders;

use App\Enums\ExhibitionStatus;
use App\Models\Exhibition;
use Illuminate\Database\Seeder;

class ExhibitionSeeder extends Seeder
{
    /**
     * Seed agenda pameran sesuai konten portal publik.
     */
    public function run(): void
    {
        $exhibitions = [
            [
                'slug' => 'gema-nusantara-bienale-seni-rupa-2026',
                'title' => 'Gema Nusantara: Bienale Seni Rupa 2026',
                'status' => ExhibitionStatus::SedangBerlangsung,
                'start_date' => '2026-12-18',
                'end_date' => '2027-01-10',
                'opening_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
                'location' => 'Galeri Utama ISBN',
                'curator' => 'Hendra Gunawan',
                'ticket_info' => 'Gratis (Terbuka untuk Umum)',
                'poster_path' => 'images/poster-gema-nusantara.jpg',
                'is_featured' => true,
                'description' => "Bienale tahunan Institut Seni dan Budaya Nusantara menghadirkan 24 karya pilihan mahasiswa, dosen, dan perupa tamu yang menelaah hubungan antara material alam Nusantara, memori ekologis, serta bahasa rupa kontemporer.\n\nPameran ini dibagi ke dalam tiga bab kuratorial: Jejak Material, Tubuh dan Ritual, serta Ekologi Cahaya. Setiap bab menghadirkan kombinasi karya dua dimensi, objek, instalasi, dan media gerak yang saling berdialog.\n\nSelain pameran utama, pengunjung dapat mengikuti tur kuratorial setiap Sabtu pukul 10.00 WIB dan diskusi seniman di ruang auditorium Galeri Utama. Seluruh program terbuka untuk umum dengan registrasi daring.",
            ],
            [
                'slug' => 'anyam-ruang-arsitektur-kriya',
                'title' => 'Anyam & Ruang: Arsitektur Kriya',
                'status' => ExhibitionStatus::AkanDatang,
                'start_date' => '2027-01-12',
                'end_date' => '2027-01-28',
                'opening_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
                'location' => 'Paviliun Kriya',
                'curator' => 'Ratna Sari',
                'ticket_info' => 'Gratis untuk Umum',
                'poster_path' => 'images/poster-anyam-ruang.jpg',
                'is_featured' => true,
                'description' => "Anyam & Ruang: Arsitektur Kriya menelaah anyaman bukan hanya sebagai teknik kriya, melainkan sebagai sistem konstruksi ruang. Pameran menghadirkan studi maket, panel anyaman, serta ruang pengalaman yang dibangun dari bambu, rotan, dan serat pandan.\n\nKurator Ratna Sari mengajak pengunjung membaca logika anyaman sebagai pengetahuan arsitektural Nusantara yang terus berkembang dalam desain kontemporer.",
            ],
            [
                'slug' => 'tanah-api-keramik-kontemporer',
                'title' => 'Tanah & Api: Keramik Kontemporer',
                'status' => ExhibitionStatus::AkanDatang,
                'start_date' => '2027-02-05',
                'end_date' => '2027-02-20',
                'opening_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
                'location' => 'Galeri Sayap Barat ISBN',
                'curator' => 'Nadia Kartika',
                'ticket_info' => 'Gratis untuk Umum',
                'poster_path' => 'images/poster-tanah-api.jpg',
                'is_featured' => false,
                'description' => "Tanah & Api: Keramik Kontemporer mempertemukan praktik keramik tradisional dengan eksperimen material kontemporer. Pameran menampilkan karya stoneware, porselen, dan objek eksperimental hasil pembakaran tungku kayu.\n\nMelalui pameran ini, Nadia Kartika menyoroti jejak ekologis keramik—dari tambang tanah liat hingga konsumsi kayu bakar—sebagai bagian dari percakapan keberlanjutan.",
            ],
            [
                'slug' => 'cahaya-bambu-dan-suara',
                'title' => 'Cahaya Bambu & Suara',
                'status' => ExhibitionStatus::Selesai,
                'start_date' => '2026-11-04',
                'end_date' => '2026-11-24',
                'opening_hours' => 'Selasa–Minggu, 09.00–17.00 WIB',
                'location' => 'Teater Pertunjukan ISBN',
                'curator' => 'Dimas Wijaya',
                'ticket_info' => 'Rp 25.000 (Mahasiswa Gratis)',
                'poster_path' => 'images/poster-cahaya-bambu.jpg',
                'is_featured' => false,
                'description' => "Cahaya Bambu & Suara merupakan program pertunjukan lintas media yang memadukan instalasi cahaya, komposisi musik eksperimental, dan dokumentasi gerak tari. Program ini berlangsung selama tiga pekan di Teater Pertunjukan ISBN.\n\nSebagai arsip pameran, halaman ini mendokumentasikan karya dan catatan kuratorial yang ditampilkan. Rekaman pertunjukan dapat diakses melalui layanan arsip Perpustakaan Seni ISBN.",
            ],
        ];

        foreach ($exhibitions as $exhibition) {
            Exhibition::updateOrCreate(
                ['slug' => $exhibition['slug']],
                $exhibition,
            );
        }
    }
}
