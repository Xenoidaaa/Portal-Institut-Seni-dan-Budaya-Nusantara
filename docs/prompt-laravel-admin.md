# Prompt Autentikasi & Panel Admin CRUD Laravel 13 — Portal ISBN

Gantikan route placeholder `/admin/login` dengan sistem **autentikasi admin** dan **panel manajemen konten (CRUD)** di Laravel 13 yang kompatibel dengan MySQL lokal maupun PostgreSQL Supabase.

## Referensi Wajib
Baca terlebih dahulu:
- `AGENTS.md` dan `docs/PRD.md`
- `bootstrap/app.php` dan `routes/web.php`
- `database/migrations/` dan `app/Models/` (`User`, `Artwork`, `Exhibition`, `News`, `Announcement`, `SiteSetting`, `StudyProgram`, `Facility`)
- `app/Enums/` (`ArtworkCategory`, `ExhibitionStatus`)
- Layout dan komponen Blade publik di `resources/views/layouts/` dan `resources/views/components/`
- Referensi tampilan admin di `frontend/admin/` dan `frontend/admin-login.html` (jika ada). **Jangan** membaca string base64 di `design/screens/`.

## 1. Autentikasi & Proteksi Role Admin
- Buat middleware `EnsureUserIsAdmin` (`php artisan make:middleware EnsureUserIsAdmin`) yang memastikan user sudah login (`$request->user()`) dan memiliki `role === 'admin'`; jika bukan admin, kembalikan `403 Forbidden`.
- Daftarkan alias middleware (mis. `'admin' => EnsureUserIsAdmin::class`) serta konfigurasi redirect guest/user di `bootstrap/app.php` di dalam `->withMiddleware(function (Middleware $middleware) { ... })` menggunakan `$middleware->alias(...)` dan `$middleware->redirectTo(guests: fn () => route('admin.login'), users: fn () => route('admin.dashboard'))` agar tamu yang mengakses `/admin/*` langsung diarahkan ke `/admin/login`.
- Buat `Admin\AuthController`:
  - `GET /admin/login` (`admin.login`, middleware `guest`): tampilan form login bertema editorial gelap senada portal ISBN.
  - `POST /admin/login` (`admin.login.attempt`, middleware `guest` + `throttle:5,1` atau `RateLimiter`): validasi email & password, `Auth::attempt($credentials, $request->boolean('remember'))`, cek `role === 'admin'` (jika bukan admin langsung logout dan kembalikan error ramah), lalu `$request->session()->regenerate()` dan redirect ke `intended(route('admin.dashboard'))`.
  - `POST /admin/logout` (`admin.logout`, middleware `auth`): `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()`, redirect ke `route('admin.login')`.
- Pastikan pesan gagal login bersifat umum (mis. email atau kata sandi salah) tanpa membocorkan apakah email terdaftar atau tidak.

## 2. Layout & Dashboard Admin (`/admin`)
Seluruh route admin selain login wajib berada dalam grup prefix `/admin`, name prefix `admin.`, dan middleware `['auth', 'admin']`:
- Buat layout khusus `resources/views/layouts/admin.blade.php` (Tailwind CSS v4 + Alpine.js, *sidebar* responsif dengan *drawer* mobile di 360 px, *topbar* info user + tombol Logout `POST` + tautan `Lihat Situs Publik`).
- **`GET /admin` (`admin.dashboard`):** kartu ringkasan jumlah Karya, Pameran (termasuk jumlah yang sedang berlangsung), Berita, dan Pengumuman, serta tabel singkat karya/pameran terbaru dan tombol aksi cepat (`Tambah Karya`, `Tambah Pameran`, `Tambah Berita`).
- Tambahkan **flash message** (`session('success')` / `session('error')`) yang bisa ditutup via Alpine.js dan **modal konfirmasi hapus** berbasis Alpine.js sebelum submit form `DELETE`.

## 3. Modul CRUD Admin (Resource Routes)
Gunakan **Form Request** terpisah (`app/Http/Requests/Admin/...`), validasi `Rule::enum(...)` untuk Enum, dan aturan `max:N` yang persis mengikuti panjang kolom `string(N)` di migration aktual:

1. **`admin.artworks.*` (`Admin\ArtworkController`):** CRUD Galeri Karya (`artworks`)
   - Index: pencarian judul/seniman, filter kategori & tahun, `with('exhibition')`, `paginate()->withQueryString()`, *empty state* ramah.
   - Create/Edit: judul, slug otomatis (unik, tetap bisa diedit manual dan aman saat update dengan `Rule::unique()->ignore(...)`), nama seniman, kategori (`ArtworkCategory`), tahun, medium, dimensi, deskripsi, pameran terkait (opsional dropdown dari `Exhibition`), checkbox `is_featured`, serta pemilihan gambar.
   - Delete: hapus data dengan aman dan tampilkan pesan sukses.
2. **`admin.exhibitions.*` (`Admin\ExhibitionController`):** CRUD Agenda Pameran (`exhibitions`)
   - Index: pencarian judul/lokasi, filter status (`ExhibitionStatus`), `withCount('artworks')`, `paginate()->withQueryString()`.
   - Create/Edit: seluruh kolom aktual tabel `exhibitions`, validasi `end_date >= start_date`, slug unik, status via `Rule::enum(ExhibitionStatus::class)`, `is_featured`, dan poster.
   - Delete: relasi karya aman karena `nullOnDelete()` di database (beri keterangan ramah di modal hapus bahwa karya terkait tidak ikut terhapus, hanya dilepas dari pameran).
3. **`admin.news.*` (`Admin\NewsController`):** CRUD Berita (`news`) — sesuaikan seluruh field dengan kolom aktual tabel `news` (termasuk status publikasi/tanggal terbit jika ada).
4. **`admin.announcements.*` (`Admin\AnnouncementController`):** CRUD Pengumuman (`announcements`) — sesuaikan seluruh field dengan kolom aktual tabel `announcements`.

## 4. Strategi Gambar (Aman untuk Lokal & Vercel)
- **Jangan** bergantung pada penyimpanan upload persisten di `public/` atau disk lokal karena Vercel bersifat *read-only* dan *ephemeral*.
- Pada form Karya, Pameran, dan Berita, sediakan:
  - Input teks/URL gambar (`image_path` / `poster_path` atau nama kolom aktual) yang menerima path relatif aman ke file `public/images/...` maupun URL `https://...` valid (tolak skema berbahaya seperti `javascript:`).
  - Pilihan cepat (*quick picker* / `<select>` atau daftar thumbnail opsional) dari file yang sudah tersedia di `public/images/` agar pengujian lokal maupun demo online berjalan mulus tanpa upload gagal.
  - Pratinjau gambar langsung menggunakan Alpine.js.

## 5. Keamanan, Aksesibilitas & Batasan
- Gunakan *escaping* Blade `{{ }}` (tanpa `{!! !!}`), `@csrf`, `@method('PUT')` / `@method('DELETE')`, dan query Eloquent terparameterisasi.
- Gunakan Semantic HTML5, `<label>` untuk setiap input, atribut `alt`, responsif rapi di **360 px** dan **1366 px**, serta seluruh teks UI dan pesan validasi berbahasa Indonesia natural.
- **Jangan** membaca, mengubah, atau menampilkan isi `.env`.
- **Jangan** mengubah atau menghapus `design/`, `docs/`, atau `frontend/`.
- **Jangan** menjalankan `migrate:fresh` atau menghapus data seed yang sudah ada.
- Jangan menampilkan password admin *dummy* langsung di halaman login Blade.

## Verifikasi Akhir
1. Jalankan `npm run build`.
2. Jalankan `php artisan route:list --except-vendor` dan pastikan seluruh route admin serta publik terdaftar rapi tanpa konflik.
3. Jalankan `php artisan view:cache`.
4. Laporkan daftar file baru/diubah, daftar route admin, dan catatan keamanan atau langkah pengujian yang perlu dicek manual di browser.
