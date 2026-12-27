# Prompt Halaman Publik Blade Laravel 13 — Portal Institut Seni dan Budaya Nusantara (ISBN)

Implementasikan seluruh halaman publik **Portal Institut Seni dan Budaya Nusantara (ISBN)** di Laravel 13 menggunakan data dinamis dari database (MySQL lokal, kompatibel PostgreSQL Supabase).

## Referensi Wajib
Baca terlebih dahulu:
- `AGENTS.md`
- `docs/PRD.md`
- `design/DESIGN.md` dan `design/design-tokens.json`
- `package.json`, `resources/js/app.js`, dan `resources/css/app.css`
- Seluruh file struktur & tampilan publik di `frontend/` (`index.html`, `galeri.html`, `galeri/`, `pameran.html`, `pameran/`, `berita.html`, `berita/`, `pengumuman.html`, `pengumuman/`, `profil.html`, `program-studi.html`, `fasilitas.html`, `404.html`, serta `assets/css/` dan `assets/js/`).
- Skema database aktual di `database/migrations/`, `app/Models/` (`Announcement`, `Artwork`, `Exhibition`, `Facility`, `News`, `SiteSetting`, `StudyProgram`, `User`), dan `app/Enums/`.

**Jangan** membaca atau menyalin string gambar *inline base64* di dalam `design/screens/`.

## Scope Halaman, Controller & Route
Buat controller publik di `app/Http/Controllers/` dan daftarkan *named routes* yang rapi di `routes/web.php`:

1. **`HomeController` (`/`, `home`):**
   - Hero section, Sambutan Rektor, Visi & Misi, Program Studi, sorotan Galeri Karya, Agenda Pameran terdekat, Fasilitas Kampus, Berita Terbaru, Pengumuman, serta kontak/footer.
   - Ambil pengaturan/teks situs dari `SiteSetting` sesuai kolom aktual yang ada di database.
2. **`ArtworkController`:**
   - `/galeri` (`artworks.index`): pencarian judul/seniman, filter kategori berdasarkan Enum di `app/Enums/`, dan filter tahun berbasis query string. Gunakan `paginate()` dengan `withQueryString()` dan tampilkan *empty state* yang ramah jika hasil kosong.
   - `/galeri/{artwork:slug}` (`artworks.show`): metadata kuratorial dalam `<dl>`, modal *lightbox*/zoom foto menggunakan **Alpine.js**, tautan ke pameran terkait (jika ada), dan daftar karya lain.
3. **`ExhibitionController`:**
   - `/pameran` (`exhibitions.index`): pencarian dan filter tab status (`Semua`, `Sedang Berlangsung`, `Akan Datang`, `Selesai`) berbasis Enum di `app/Enums/`, dengan `paginate()->withQueryString()` bila relevan dan *empty state* ramah.
   - `/pameran/{exhibition:slug}` (`exhibitions.show`): jadwal, jam kunjungan, lokasi, kurator, info tiket, deskripsi lengkap, serta grid karya terkait (`$exhibition->artworks`).
4. **Halaman Pendukung (sesuai `frontend/` & `docs/PRD.md` agar tidak ada *broken link*):**
   - `/berita` (`news.index`) dan detail berita `/berita/{news:slug}` (`news.show`) — sesuaikan route key dengan kolom tabel aktual.
   - `/pengumuman` (`announcements.index`) dan halaman detailnya bila ada di `frontend/pengumuman/` atau kolom slug di tabel `announcements`.
   - `/profil` (`profile`) — profil institusi, sambutan rektor, visi & misi dari `SiteSetting`.
   - `/program-studi` (`study-programs.index`) — daftar program studi dari model `StudyProgram`.
   - `/fasilitas` (`facilities.index`) — daftar fasilitas kampus dari model `Facility`.
5. **Halaman 404 Custom:**
   - Buat `resources/views/errors/404.blade.php` dengan referensi `frontend/404.html`, lengkap dengan tombol kembali ke Beranda dan Galeri Karya.
6. **Tombol `Login Admin`:**
   - Arahkan ke URL `/admin/login` (sesuai rencana tahap Auth & Admin CRUD berikutnya) tanpa membuat autentikasi palsu/tidak aman di tahap ini. Berikan keterangan jelas pada laporan akhir bahwa route tersebut akan diaktifkan pada tahap berikutnya (atau siapkan route view *placeholder* sementara yang aman jika diperlukan agar tidak langsung error saat diklik).

## Aturan Teknis & Desain
- **Layout & Komponen Blade:** Buat layout utama (`resources/views/layouts/app.blade.php` atau `<x-layouts.app>`) dan komponen reusable di `resources/views/components/` (header/navbar responsif dengan penanda menu aktif, footer, badge status/kategori, kartu karya, kartu pameran, dan pagination bila perlu).
- **Tailwind CSS v4 & Vite:** Muat aset lewat `@vite(['resources/css/app.css', 'resources/js/app.js'])`. Salin token warna dan tipografi dari `design/design-tokens.json` dan `frontend/` ke `resources/css/app.css` menggunakan blok `@theme { ... }` Tailwind v4.
- **Alpine.js Wajib:** Cek `package.json` dan `resources/js/app.js`; bila `alpinejs` belum terpasang atau belum dijalankan, pasang lewat `npm install alpinejs` lalu daftarkan dan jalankan `Alpine.start()`. Gunakan Alpine.js (`x-data`, `x-show`, `x-transition`, `@keydown.escape.window`) untuk *drawer* menu mobile dan *lightbox* detail karya. Jangan menyalin DOM listener JS mentah dari `frontend/assets/js/app.js`.
- **Aset Gambar:** Gunakan file gambar lokal yang sudah ada di `public/images/` (25 file: `artwork-*`, `facility-*`, `hero-exhibition.jpg`, `news-*`, `poster-*`, `rector-portrait.jpg`) sesuai nilai path di database/seeder. Jangan membuat gambar base64 baru.
- **Keamanan & Performa Query:** Gunakan *eager loading* (`with(...)`) untuk mencegah N+1 query, selalu gunakan *escaping* Blade `{{ }}` (hindari `{!! !!}`), dan validasi query parameter filter/pencarian dengan aman.
- **Semantic HTML5, Aksesibilitas & Responsivitas:** Gunakan `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<dl>`, dan `<footer>`. Semua gambar wajib punya `alt`, input form punya `<label>`, dan tata letak *mobile-first* tanpa *horizontal overflow* pada lebar **360 px** dan **1366 px**.
- **Bahasa Antarmuka:** Seluruh teks UI, navigasi, label filter, *empty state*, dan pesan error wajib berbahasa Indonesia natural.

## Batasan
- **Jangan** membaca, mengubah, atau menampilkan isi `.env`.
- **Jangan** mengubah atau menghapus file di dalam `design/`, `docs/`, maupun `frontend/`.
- **Jangan** menjalankan `migrate:fresh` atau menghapus data hasil seed yang sudah ada.

## Verifikasi Akhir
Setelah seluruh file selesai dibuat:
1. Jalankan `npm run build` dan pastikan kompilasi Vite berhasil tanpa error.
2. Jalankan `php artisan route:list --except-vendor` untuk memastikan semua route publik terdaftar tanpa konflik.
3. Laporkan daftar file baru/diubah, daftar route publik yang siap diuji di browser, serta catatan apakah ada halaman/kolom yang perlu penyesuaian.
