# Portal Institut Seni dan Budaya Nusantara (ISBN)

Portal resmi Institut Seni dan Budaya Nusantara berbasis Laravel 13, Blade, Tailwind CSS v4, dan Alpine.js. Database pengembangan lokal menggunakan MySQL (`db_isbn`) dan skema dirancang kompatibel untuk PostgreSQL (Supabase).

## Menyiapkan Database Lokal

```bash
php artisan migrate:fresh --seed
```

Seluruh seeder bersifat modular dan idempoten (`updateOrCreate` berdasarkan `slug`, `email`, atau `name`), sehingga aman dijalankan berulang kali.

## Akun Admin Demo (Pengembangan Lokal)

Akun admin dummy dibuat oleh `AdminUserSeeder` untuk keperluan pengujian lokal:

- **Email:** `admin@isbn.local`
- **Password:** `admin12345`

Nilai tersebut adalah kredensial demo semata (bukan kredensial produksi) dan dapat ditimpa melalui environment variable `ADMIN_EMAIL`, `ADMIN_PASSWORD`, serta `ADMIN_NAME` tanpa mengubah kode seeder.

## Catatan Modul

- **Galeri Karya (`artworks`)** dan **Agenda Pameran (`exhibitions`)** merupakan modul khusus dengan relasi `Exhibition::artworks()` (`hasMany`) dan `Artwork::exhibition()` (`belongsTo`).
- Status pameran dan kategori karya disimpan sebagai kolom `string` (bukan `ENUM` database) dengan backed enum PHP `App\Enums\ExhibitionStatus` dan `App\Enums\ArtworkCategory`.
- Aset gambar publik disalin dari `frontend/assets/images/` ke `public/images/` dan dirujuk oleh seeder dengan path `images/...`.
