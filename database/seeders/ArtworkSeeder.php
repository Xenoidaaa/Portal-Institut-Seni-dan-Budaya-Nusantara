<?php

namespace Database\Seeders;

use App\Enums\ArtworkCategory;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    /**
     * Seed galeri karya beserta relasi opsional ke agenda pameran.
     */
    public function run(): void
    {
        $exhibitionIds = Exhibition::query()->pluck('id', 'slug');

        $artworks = [
            [
                'slug' => 'jejak-sunyi-nusantara',
                'exhibition_slug' => 'gema-nusantara-bienale-seni-rupa-2026',
                'title' => 'Jejak Sunyi Nusantara',
                'artist_name' => 'Raka Pratama',
                'category' => ArtworkCategory::SeniRupa,
                'year' => 2026,
                'medium' => 'Cat minyak & daun emas di atas kanvas',
                'dimensions' => '180 × 140 cm',
                'image_path' => 'images/artwork-jejak-sunyi.jpg',
                'is_featured' => true,
                'description' => "Melalui sapuan terakota berlapis dan kilau daun emas yang teredam, karya ini merefleksikan ingatan geografis kepulauan dan ketenangan ruang ritual. Komposisi abstrak ini mengajak pengamat menelusuri jejak waktu pada permukaan kanvas yang bertekstur.\n\nDalam konteks pameran Gema Nusantara 2026, karya ini ditempatkan sebagai pembuka narasi mengenai memori material: bagaimana tanah, pigmen, dan logam mulia menyimpan jejak sejarah kepulauan Nusantara.",
            ],
            [
                'slug' => 'monolit-kayu-perunggu',
                'exhibition_slug' => 'gema-nusantara-bienale-seni-rupa-2026',
                'title' => 'Monolit Kayu & Perunggu',
                'artist_name' => 'Sari Kusuma',
                'category' => ArtworkCategory::Patung,
                'year' => 2026,
                'medium' => 'Kayu jati & cor perunggu',
                'dimensions' => '210 × 65 × 65 cm',
                'image_path' => 'images/artwork-monolit.jpg',
                'is_featured' => true,
                'description' => "Monolit Kayu & Perunggu mengeksplorasi perjumpaan antara kehangatan serat kayu jati tua dan ketegasan cor perunggu. Bentuk vertikalnya yang masif mengingatkan pada prasasti dan tugu penanda zaman, namun dibiarkan terbuka terhadap cahaya dan ruang pamer.\n\nSari Kusuma mengolah sambungan kayu tanpa sekrup dan menuangkan perunggu pada suhu tinggi, menghasilkan tekstur yang menegangkan antara yang rapuh dan yang abadi.",
            ],
            [
                'slug' => 'tenun-aksara-malam',
                'exhibition_slug' => 'anyam-ruang-arsitektur-kriya',
                'title' => 'Tenun Aksara Malam',
                'artist_name' => 'Larasati Dewi',
                'category' => ArtworkCategory::Kriya,
                'year' => 2025,
                'medium' => 'Tenun ikat pewarna alam & benang sutra',
                'dimensions' => '240 × 110 cm',
                'image_path' => 'images/artwork-tenun-aksara.jpg',
                'is_featured' => true,
                'description' => "Tenun Aksara Malam menerjemahkan motif aksara tradisional ke dalam susunan benang sutra dan pewarna alami. Biru indigo yang pekat dibangun berlapis untuk menghadirkan suasana malam sebagai ruang refleksi.\n\nLarasati Dewi menenun karya ini bersama kelompok penenun binaan di Yogyakarta, memadukan teknik ikat warna dengan komposisi geometris kontemporer.",
            ],
            [
                'slug' => 'gerak-lampau-panggung',
                'exhibition_slug' => 'cahaya-bambu-dan-suara',
                'title' => 'Gerak Lampau Panggung',
                'artist_name' => 'Bagas Wicaksono',
                'category' => ArtworkCategory::Fotografi,
                'year' => 2026,
                'medium' => 'Cetak pigment archival di atas kertas katun',
                'dimensions' => '100 × 150 cm',
                'image_path' => 'images/artwork-gerak-lampau.jpg',
                'is_featured' => true,
                'description' => "Gerak Lampau Panggung mendokumentasikan momen ketika tubuh, cahaya, dan bayangan bertemu di panggung pertunjukan. Foto ini diambil dalam rangkaian latihan pertunjukan tari kontemporer yang mengangkat gerak tradisi Nusantara.\n\nMelalui pencetakan pigment archival di atas kertas katun, Bagas Wicaksono menghadirkan detail tekstur kain dan jejak gerak yang terasa hidup.",
            ],
            [
                'slug' => 'bejana-abu-merapi',
                'exhibition_slug' => 'tanah-api-keramik-kontemporer',
                'title' => 'Bejana Abu Merapi',
                'artist_name' => 'Nadia Kartika',
                'category' => ArtworkCategory::Kriya,
                'year' => 2025,
                'medium' => 'Stoneware reduksi & abu vulkanik Merapi',
                'dimensions' => 'Variatif, tinggi 45–72 cm',
                'image_path' => 'images/artwork-bejana-abu.jpg',
                'is_featured' => true,
                'description' => "Bejana Abu Merapi adalah seri wadah stoneware yang dibakar dengan teknik reduksi dan lapisan abu vulkanik dari lereng Merapi. Warna permukaannya bergerak antara cokelat tanah, hitam arang, dan kilau kaca alami.\n\nNadia Kartika ingin merayakan hubungan erat antara tanah, api, dan kehidupan masyarakat sekitar gunung sebagai bagian dari ekologi budaya Nusantara.",
            ],
            [
                'slug' => 'anyaman-cahaya-bambu',
                'exhibition_slug' => 'gema-nusantara-bienale-seni-rupa-2026',
                'title' => 'Anyaman Cahaya Bambu',
                'artist_name' => 'Kolektif Studio Tiga',
                'category' => ArtworkCategory::Instalasi,
                'year' => 2026,
                'medium' => 'Bambu belah, serat rotan & proyeksi cahaya',
                'dimensions' => 'Dimensi ruang 6 × 4 × 3,5 m',
                'image_path' => 'images/artwork-anyaman-cahaya.jpg',
                'is_featured' => true,
                'description' => "Instalasi ini merangkai bilah bambu menjadi struktur anyaman ruang yang berlapis. Proyeksi cahaya mengubah pola anyaman menjadi bayangan bergerak di lantai dan dinding galeri.\n\nKolektif Studio Tiga melibatkan pengrajin bambu lokal dalam proses penciptaan, menjadikan pengetahuan teknik tradisi sebagai inti bahasa visual karya.",
            ],
            [
                'slug' => 'resonansi-layar-sunyi',
                'exhibition_slug' => 'gema-nusantara-bienale-seni-rupa-2026',
                'title' => 'Resonansi Layar Sunyi',
                'artist_name' => 'Kolektif Studio Tiga',
                'category' => ArtworkCategory::Multimedia,
                'year' => 2026,
                'medium' => 'Video kanal tunggal, audio spasial & layar kain',
                'dimensions' => 'Durasi 12 menit 40 detik',
                'image_path' => 'images/artwork-resonansi-layar.jpg',
                'is_featured' => false,
                'description' => "Resonansi Layar Sunyi adalah karya video kanal tunggal dengan tata suara spasial yang merekam jejak cahaya dan bunyi di ruang-ruang pamer yang sepi. Gambar-gambar lambatnya disusun seperti lapisan memori yang saling tumpang tindih.\n\nKarya ini menjadi bagian dari rangkaian eksperimen Kolektif Studio Tiga tentang bagaimana media audiovisual dapat menghadirkan pengalaman meruang bagi pengunjung galeri.",
            ],
        ];

        foreach ($artworks as $artwork) {
            $exhibitionSlug = $artwork['exhibition_slug'];
            unset($artwork['exhibition_slug']);

            Artwork::updateOrCreate(
                ['slug' => $artwork['slug']],
                [
                    ...$artwork,
                    'exhibition_id' => $exhibitionIds[$exhibitionSlug] ?? null,
                    'status' => 'published',
                ],
            );
        }
    }
}
