<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Seed pengumuman akademik dan layanan kampus.
     */
    public function run(): void
    {
        $announcements = [
            [
                'slug' => 'pembukaan-seleksi-portofolio-jalur-prestasi-seni-2027',
                'title' => 'Pembukaan Seleksi Portofolio Jalur Prestasi Seni 2027',
                'category' => 'Penerimaan',
                'published_at' => '2026-12-20',
                'content' => "Seleksi Portofolio Jalur Prestasi Seni 2027 resmi dibuka. Jalur ini ditujukan bagi calon mahasiswa yang memiliki capaian dan portofolio karya di bidang seni rupa, kriya, desain, tari, musik, film, atau media.\n\nPendaftaran berlangsung hingga 28 Februari 2027 melalui laman penerimaan resmi ISBN. Calon mahasiswa wajib mengunggah portofolio berisi maksimal 10 karya beserta ringkasan konsep.\n\nTahapan seleksi meliputi evaluasi portofolio, wawancara daring, dan presentasi karya. Pengumuman hasil seleksi akan disampaikan pada 20 Maret 2027.",
            ],
            [
                'slug' => 'panggilan-terbuka-karya-tugas-akhir-katalog-galeri',
                'title' => 'Panggilan Terbuka Karya Tugas Akhir untuk Katalog Galeri',
                'category' => 'Kuratorial',
                'published_at' => '2026-12-15',
                'content' => "Galeri Kampus ISBN membuka panggilan terbuka bagi mahasiswa tingkat akhir dan alumni yang menyelesaikan karya tugas akhir pada 2025–2026 untuk masuk ke dalam katalog galeri edisi 2027.\n\nBerkas yang perlu dikirimkan meliputi judul karya, nama seniman, kategori, media, dimensi, tahun, deskripsi kuratorial singkat, serta foto resolusi tinggi minimal 2000 piksel.\n\nBatas pengiriman berkas adalah 31 Januari 2027. Kurator akan menyeleksi karya dan menghubungi pencipta terpilih untuk sesi wawancara.",
            ],
            [
                'slug' => 'jadwal-uji-kompetensi-studio-semester-gasall',
                'title' => 'Jadwal Uji Kompetensi Studio Semester Gasal 2026/2027',
                'category' => 'Akademik',
                'published_at' => '2026-12-08',
                'content' => "Uji kompetensi studio Semester Gasal 2026/2027 akan dilaksanakan pada 12–16 Januari 2027. Seluruh mahasiswa wajib mempersiapkan dokumentasi proses dan karya akhir sesuai panduan masing-masing program studi.\n\nJadwal rinci per program studi dan ruang studio dapat diunduh melalui portal akademik. Mahasiswa diminta hadir 15 menit sebelum sesi dimulai.\n\nPerubahan jadwal hanya dapat diajukan maksimal tiga hari kerja sebelum pelaksanaan melalui koordinator studio.",
            ],
            [
                'slug' => 'penyesuaian-jam-layanan-perpustakaan-dan-galeri',
                'title' => 'Penyesuaian Jam Layanan Perpustakaan dan Galeri Kampus',
                'category' => 'Umum',
                'published_at' => '2026-12-01',
                'content' => "Selama periode libur akhir tahun akademik, Perpustakaan Seni dan Galeri Kampus ISBN memberlakukan penyesuaian jam layanan pada 24 Desember 2026 hingga 2 Januari 2027.\n\nPerpustakaan Seni buka pada Selasa–Minggu pukul 09.00–15.00 WIB, sedangkan Galeri Kampus tutup pada 25 Desember 2026 dan 1 Januari 2027.\n\nLayanan daring seperti akses katalog arsip dan konsultasi pustakawan tetap tersedia melalui surel resmi ISBN.",
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['slug' => $announcement['slug']],
                [...$announcement, 'status' => 'published'],
            );
        }
    }
}
