<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Seed berita kampus sesuai konten portal publik.
     */
    public function run(): void
    {
        $news = [
            [
                'slug' => 'simposium-seni-rupa-nusantara-2026',
                'title' => 'Simposium Seni Rupa Nusantara Hadirkan 14 Kurator Asia Tenggara',
                'category' => 'Kabar Kampus',
                'excerpt' => 'Forum tahunan ISBN membahas arsip material dan praktik kuratorial di ruang publik.',
                'thumbnail_path' => 'images/news-simposium.jpg',
                'published_at' => '2026-12-22',
                'content' => "Institut Seni dan Budaya Nusantara (ISBN) menyelenggarakan Simposium Seni Rupa Nusantara 2026 yang mempertemukan 14 kurator, peneliti, dan pengelola ruang seni dari Indonesia, Malaysia, Singapura, Filipina, dan Thailand.\n\nForum tahunan ini mengangkat tema arsip material dan praktik kuratorial di ruang publik. Para pembicara membahas bagaimana katalog pameran, catatan proses, dan arsip studio dapat menjadi sumber pengetahuan yang hidup bagi publik.\n\nSimposium dirangkai dengan kunjungan kuratorial ke Galeri Utama ISBN serta lokakarya penulisan catatan kuratorial bagi mahasiswa dan praktisi muda.\n\nRekaman sesi dan ringkasan materi akan dipublikasikan melalui kanal resmi ISBN dan Perpustakaan Seni pada Januari 2027.",
            ],
            [
                'slug' => 'mahasiswa-kriya-raih-penghargaan-tekstil',
                'title' => 'Mahasiswa Kriya ISBN Raih Penghargaan Desain Tekstil Kontemporer',
                'category' => 'Prestasi',
                'excerpt' => 'Karya pewarnaan alam indigo dan serat nanas terpilih sebagai karya terbaik kategori eksperimental.',
                'thumbnail_path' => 'images/news-tekstil.jpg',
                'published_at' => '2026-12-14',
                'content' => "Mahasiswa Program Studi Kriya ISBN kembali menorehkan prestasi di tingkat nasional melalui karya tekstil kontemporer berbasis pewarnaan alam indigo dan serat nanas.\n\nKarya tersebut terpilih sebagai karya terbaik kategori eksperimental dalam Kompetisi Desain Tekstil Kontemporer 2026 yang diikuti oleh perwakilan dari 32 perguruan tinggi seni.\n\nProses penciptaan karya melibatkan riset panjang tentang teknik pewarnaan tradisional, eksperimen ketahanan warna, serta pengolahan serat nanas menjadi lembaran kain yang lentur dan ringan.\n\nKarya ini akan dipamerkan pada rangkaian Anyam & Ruang: Arsitektur Kriya di Paviliun Kriya pada Januari 2027.",
            ],
            [
                'slug' => 'pameran-karya-tugas-akhir-semester-gasall',
                'title' => 'Pameran Karya Tugas Akhir Semester Gasal Dibuka untuk Publik',
                'category' => 'Agenda',
                'excerpt' => 'Lebih dari 80 karya tugas akhir mahasiswa lintas program studi dipamerkan di Galeri Utama dan Paviliun Kriya hingga akhir Desember.',
                'thumbnail_path' => 'images/news-kurasi.jpg',
                'published_at' => '2026-12-05',
                'content' => "Pameran Karya Tugas Akhir Semester Gasal 2026/2027 resmi dibuka untuk publik. Sebanyak lebih dari 80 karya mahasiswa dari enam program studi dipajang di Galeri Utama dan Paviliun Kriya.\n\nKarya yang ditampilkan mencakup lukisan, patung, kriya tekstil dan keramik, fotografi, film pendek, komposisi musik, hingga pertunjukan tari. Setiap karya disertai catatan kuratorial singkat yang ditulis oleh mahasiswa pencipta.\n\nPameran terbuka setiap Selasa–Minggu pukul 09.00–17.00 WIB hingga 31 Desember 2026. Pengunjung dapat mengikuti tur mahasiswa setiap Rabu dan Sabtu pukul 13.00 WIB.",
            ],
            [
                'slug' => 'lokakarya-kurasi-arsip-seni-nusantara',
                'title' => 'Lokakarya Kurasi Arsip Seni Nusantara Digelar di Perpustakaan ISBN',
                'category' => 'Kabar Kampus',
                'excerpt' => 'Peserta belajar mengolah katalog pameran lama, foto dokumentasi, dan catatan studio menjadi arsip digital yang mudah diakses.',
                'thumbnail_path' => 'images/news-workshop.jpg',
                'published_at' => '2026-11-28',
                'content' => "Perpustakaan Seni ISBN menggelar lokakarya kurasi arsip bertema Merawat Ingatan Seni Nusantara. Kegiatan ini diikuti oleh pustakawan, mahasiswa, pengelola galeri kampus, dan komunitas arsip lokal.\n\nPeserta mempelajari cara mengidentifikasi, mendeskripsikan, dan mendigitalisasi katalog pameran lama, foto dokumentasi pertunjukan, serta catatan proses studio seniman.\n\nHasil lokakarya akan diintegrasikan ke dalam katalog arsip digital ISBN yang dapat diakses secara terbuka untuk keperluan riset dan kurasi.",
            ],
            [
                'slug' => 'residensi-seniman-muda-2027-dibuka',
                'title' => 'Program Residensi Seniman Muda 2027 Resmi Dibuka',
                'category' => 'Agenda',
                'excerpt' => 'Residensi selama enam pekan ini terbuka bagi perupa, koreografer, musisi, dan pembuat film yang mengangkat isu tradisi dan ekologi.',
                'thumbnail_path' => 'images/news-residensi.jpg',
                'published_at' => '2026-11-18',
                'content' => "ISBN membuka pendaftaran Program Residensi Seniman Muda 2027 untuk periode Maret–Juni. Program ini memberikan ruang kerja, akses studio, bimbingan kurator, serta dukungan produksi karya.\n\nResidensi menyoroti tema Tradisi, Material, dan Ekologi. Seniman diajak menempatkan pengetahuan lokal dan praktik berkelanjutan sebagai titik tolak penciptaan kontemporer.\n\nPendaftaran dibuka hingga 15 Januari 2027. Informasi lengkap dan formulir pendaftaran dapat diperoleh melalui sekretariat Galeri Kampus ISBN.",
            ],
            [
                'slug' => 'pertunjukan-cahaya-bambu-suara-tutup-november',
                'title' => 'Pertunjukan Cahaya Bambu & Suara Tutup Program November',
                'category' => 'Kabar Kampus',
                'excerpt' => 'Rangkaian pertunjukan lintas media di Teater Pertunjukan ISBN ditutup dengan diskusi seniman dan pementasan kolaboratif.',
                'thumbnail_path' => 'images/news-pertunjukan.jpg',
                'published_at' => '2026-11-02',
                'content' => "Program Cahaya Bambu & Suara di Teater Pertunjukan ISBN resmi ditutup pada 24 November 2026. Rangkaian pertunjukan ini menghadirkan kolaborasi antara perancang cahaya, komposer, penari, dan perajin bambu.\n\nMalam penutupan diisi dengan pementasan kolaboratif yang menggabungkan instalasi cahaya, ansambel gamelan eksperimental, serta dokumentasi gerak tari yang direkam secara langsung.\n\nDokumentasi pertunjukan dan katalog program akan diarsipkan di Perpustakaan Seni ISBN sebagai bagian dari koleksi seni pertunjukan kontemporer.",
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [...$item, 'status' => 'published'],
            );
        }
    }
}
