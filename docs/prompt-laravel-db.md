# Prompt Database Laravel 13 — Portal Institut Seni dan Budaya Nusantara (ISBN)

Digunakan pada tahap implementasi database lokal (MySQL `db_isbn`) dengan skema yang siap dipindahkan ke PostgreSQL (Supabase).

## Prompt untuk OpenCode

Baca `AGENTS.md`, `docs/PRD.md`, serta struktur data di `frontend/` (terutama `frontend/assets/js/` dan halaman HTML publik). **Jangan** membaca atau menyalin string gambar *inline base64* di dalam `design/screens/`.

Bangun lapisan database **Laravel 13** untuk Portal Institut Seni dan Budaya Nusantara (ISBN) dengan rincian berikut:

### 1. PHP Backed Enums (`app/Enums/`)
Buat menggunakan `php artisan make:enum Enums/<Nama> --string`:
- `ExhibitionStatus` — nilai string sesuai status pameran (`sedang_berlangsung`, `akan_datang`, `selesai`) lengkap dengan method `label(): string` berbahasa Indonesia (`Sedang Berlangsung`, `Akan Datang`, `Selesai`) dan helper warna/kelas badge.
- `ArtworkCategory` — nilai string sesuai kategori karya di `docs/PRD.md` dan `frontend/`, lengkap dengan method `label(): string` berbahasa Indonesia.

### 2. Migrations (`database/migrations/`)
Pastikan kompatibel penuh dengan **MySQL** (lokal) maupun **PostgreSQL** (Supabase):
- Gunakan kolom `string()` (bukan `ENUM` bawaan database) untuk status pameran, kategori karya, dan kolom role user agar penambahan nilai cukup lewat kode PHP tanpa `ALTER TABLE`.
- Tambahkan kolom `role` (`string(20)->default('user')`, atau sesuai kebutuhan di `PRD.md`) pada tabel `users` lewat migration baru agar hak akses admin jelas.
- `exhibitions` — sesuaikan kolom dengan `docs/PRD.md` & `frontend/` (`title`, `slug` unik, `status` di-index, `start_date`, `end_date`, `opening_hours`, `location`, `curator`, `ticket_info`, `description`, `poster_path`, `is_featured` default `false` di-index, timestamps).
- `artworks` — sesuaikan kolom dengan `docs/PRD.md` & `frontend/` (`title`, `slug` unik, `artist_name`, `category` di-index, `year` di-index, `medium`, `dimensions`, `description`, `image_path`, `exhibition_id` nullable dengan `foreignId('exhibition_id')->nullable()->constrained()->nullOnDelete()`, `is_featured` default `false` di-index, timestamps).
- Tabel pendukung sesuai `docs/PRD.md`: `study_programs`, `facilities`, `news`, dan `announcements`.
- Pastikan panjang setiap kolom `string(N)` memadai dan konsisten dengan rencana aturan validasi `max:N` di form nanti.

### 3. Eloquent Models (`app/Models/`)
- Buat/perbarui model: `User`, `Exhibition`, `Artwork`, `StudyProgram`, `Facility`, `News`, dan `Announcement`.
- Gunakan method `protected function casts(): array` untuk date, boolean, integer, serta cast langsung ke `ExhibitionStatus::class` dan `ArtworkCategory::class`.
- Definisikan `protected $fillable` yang aman (atau relasi jelas: `Exhibition::artworks()` `hasMany` dan `Artwork::exhibition()` `belongsTo`).
- Tetapkan nilai default boolean (mis. `'is_featured' => false`) di `protected $attributes` pada model yang punya kolom default agar nilai di memori langsung selaras dengan database.

### 4. Aset Gambar & Seeders (`database/seeders/`)
- Jika `frontend/assets/images/` berisi file gambar ringan (bukan base64), salin ke `public/images/` lalu rujuk path tersebut di seeder; jangan membuat file gambar base64 besar.
- Buat seeder modular yang idempoten (`updateOrCreate` berdasarkan `slug` / `email`) dan berbahasa Indonesia realistis sesuai data `frontend/` dan `docs/PRD.md`, lalu panggil semuanya dari `DatabaseSeeder`.
- Buat 1 akun admin dummy untuk pengujian lokal (`role = 'admin'`). Ambil email/password dari `config()`/`env()` dengan nilai fallback dummy khusus pengembangan, dan catat akun demo tersebut di `README.md` (jangan memakai email/password asli).

### Aturan Keamanan & Batasan
- **Jangan** membaca, mengubah, atau menampilkan isi `.env`.
- **Jangan** mengubah atau menghapus file di `design/`, `docs/`, maupun `frontend/`.
- Setelah selesai, jalankan `php artisan migrate:fresh --seed`, lalu laporkan:
  1. Daftar file baru/diubah (enum, migration, model, seeder, aset gambar).
  2. Ringkasan jumlah baris data per tabel hasil seed.
  3. Daftar panjang kolom `string(N)` utama sebagai acuan validasi `max:N`.
