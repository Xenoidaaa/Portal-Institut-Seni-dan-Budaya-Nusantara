# Product Requirements Document (PRD)
## Portal Resmi Institut Seni dan Budaya Nusantara (ISBN)

- **Nomor Project:** 7
- **Jenis Institusi:** Institut Seni dan Budaya
- **Modul Khusus:** Galeri Karya & Agenda Pameran (`artworks`, `exhibitions`)
- **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL (lokal), PostgreSQL di Supabase (produksi), Vercel (deployment online)
- **Target Viewport Wajib:** 360 px (mobile) dan 1366 px (desktop)

---

## 1. Latar Belakang & Tujuan
Portal web resmi Institut Seni dan Budaya Nusantara (ISBN) dibangun sebagai pusat informasi akademik, profil kampus, serta etalase digital karya seni sivitas akademika dan agenda pameran publik. Sistem dirancang agar mudah diakses pengunjung tanpa login, mudah dikelola oleh admin melalui panel CRUD, serta siap dipublikasikan secara online.

### Tujuan Utama
1. Menyajikan profil institusi lengkap beserta berita, pengumuman, program studi, dan fasilitas secara terstruktur.
2. Menyediakan modul unggulan **Galeri Karya** dengan fitur pencarian, filter kategori/tahun, dan halaman detail karya.
3. Menyediakan modul unggulan **Agenda Pameran** dengan status jadwal (akan datang, berlangsung, selesai) serta relasi ke karya yang dipamerkan.
4. Menyediakan panel admin terautentikasi untuk mengelola seluruh konten dinamis secara aman.

---

## 2. Target Pengguna & Hak Akses

| Peran | Autentikasi | Hak Akses |
| :--- | :--- | :--- |
| **Pengunjung / Publik** | Tidak perlu login | Melihat seluruh halaman publik, mencari & memfilter galeri karya, melihat detail karya dan agenda pameran, membaca berita, pengumuman, program studi, serta fasilitas. |
| **Admin** | Wajib login (`email` + `password`) | Akses penuh dashboard admin; melakukan CRUD (Tambah, Lihat, Ubah, Hapus) pada data `artworks`, `exhibitions`, `news`, `announcements`, `study_programs`, `facilities`, serta memperbarui konten profil institusi (sambutan, visi-misi, kontak). |

*Catatan: Tidak ada fitur registrasi publik. Akun admin dibuat melalui database seeder.*

---

## 3. Ruang Lingkup Fitur Publik

### A. Fitur Dasar Portal (Wajib)
1. **Navigasi & Header:** Logo/nama ISBN, menu navigasi responsif (drawer mobile dengan Alpine.js pada layar 360 px), tautan ke beranda, profil, program studi, fasilitas, galeri karya, agenda pameran, dan berita/pengumuman.
2. **Hero Section:** Visual utama kampus/pameran sorotan, judul singkat, deskripsi ringkas, dan tombol CTA (*Jelajahi Galeri* & *Lihat Agenda Pameran*).
3. **Sambutan Rektor:** Foto/ilustrasi pimpinan, nama, jabatan, dan kutipan sambutan resmi.
4. **Visi, Misi & Profil Singkat:** Deskripsi jati diri institut, poin visi, dan daftar misi.
5. **Program Studi:** Daftar program studi seni & budaya (misalnya Seni Rupa Murni, Kriya, Desain Komunikasi Visual, Seni Tari, Seni Musik, Kajian Film & Media) lengkap dengan jenjang, akreditasi, dan deskripsi singkat.
6. **Fasilitas Kampus:** Galeri kampus, studio lukis, studio rekaman, teater pertunjukan, perpustakaan seni, dan bengkel kriya beserta foto dan keterangan.
7. **Berita Terbaru:** Ringkasan kartu berita di beranda, halaman indeks berita dengan pagination, dan halaman detail berita.
8. **Pengumuman:** Daftar pengumuman akademik/non-akademik terbaru beserta tanggal terbit, label kategori, dan halaman detail.
9. **Footer:** Informasi alamat, kontak resmi, jam layanan, tautan cepat, media sosial, dan hak cipta institusi.

### B. Modul Khusus (Pembeda Penilaian — Wajib)
1. **Galeri Karya (`artworks`)**
   - Halaman beranda menampilkan karya pilihan (*featured artworks*).
   - Halaman `/galeri`: grid responsif (1 kolom di 360 px, 3–4 kolom di 1366 px).
   - Pencarian judul/nama seniman dan filter berdasarkan **kategori** (Seni Rupa, Patung, Kriya, Fotografi, Instalasi, Multimedia) serta **tahun**.
   - Halaman detail `/galeri/{slug}`: foto resolusi penuh (atau modal zoom ringan via Alpine.js), judul, nama seniman, kategori, media/bahan, dimensi, tahun pembuatan, deskripsi kuratorial, dan tautan ke pameran terkait (jika ada).
2. **Agenda Pameran (`exhibitions`)**
   - Halaman beranda menampilkan sorotan pameran aktif/terdekat.
   - Halaman `/pameran`: filter status waktu (**Akan Datang**, **Sedang Berlangsung**, **Selesai**) dan pencarian judul/lokasi.
   - Halaman detail `/pameran/{slug}`: poster pameran, jadwal mulai–selesai, jam buka, lokasi galeri/aula, kurator, info tiket/pendaftaran (informasi statis), deskripsi, dan daftar karya (`artworks`) yang tergabung dalam pameran tersebut.

---

## 4. Ruang Lingkup Fitur Admin (`/admin`)

1. **Autentikasi:** Login, logout, proteksi route dengan middleware `auth`, pesan error validasi berbahasa Indonesia.
2. **Dashboard Ringkasan:** Kartu statistik jumlah total karya, pameran aktif/mendatang, berita, dan pengumuman, serta tautan cepat tambah data.
3. **CRUD Galeri Karya (`artworks`):** Tabel data dengan pencarian, filter kategori/status, tambah/edit karya, unggah gambar (validasi tipe & ukuran), pilih relasi opsional ke `exhibitions`, toggle *featured* & status (`draft`/`published`), dan hapus dengan konfirmasi modal Alpine.js.
4. **CRUD Agenda Pameran (`exhibitions`):** Tabel data dengan filter status, tambah/edit pameran, unggah poster, validasi `end_date >= start_date`, kelola status (`upcoming`, `ongoing`, `ended`, `draft`), dan hapus dengan konfirmasi.
5. **CRUD Berita (`news`) & Pengumuman (`announcements`):** Manajemen artikel berita (judul, slug, isi, thumbnail, tanggal terbit, status) dan pengumuman kampus.
6. **CRUD Program Studi (`study_programs`) & Fasilitas (`facilities`):** Manajemen daftar prodi dan fasilitas kampus.
7. **Pengaturan Profil Kampus (`site_settings`):** Edit teks hero, sambutan rektor, visi-misi, alamat, dan kontak footer.

---

## 5. Rancangan Data & Skema Tabel

Untuk menjamin kompatibilitas migrasi dari **MySQL (lokal)** ke **PostgreSQL (Supabase)**, gunakan tipe kolom standar (`string`, `text`, `date`, `boolean`, `integer`) dan hindari tipe `ENUM` spesifik database; validasi enum dilakukan di level aplikasi Laravel.

### Tabel Utama Modul Khusus (Wajib)

**1. `exhibitions` (Agenda Pameran)**
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Auto increment |
| `title` | `string(150)` | Judul pameran |
| `slug` | `string(180)` | Unik, untuk URL ramah SEO |
| `curator` | `string(100)` | Nama kurator (nullable) |
| `venue` | `string(150)` | Lokasi/ruang pamer |
| `start_date` | `date` | Tanggal mulai |
| `end_date` | `date` | Tanggal selesai |
| `opening_hours` | `string(100)` | Jam kunjungan (nullable) |
| `ticket_info` | `string(100)` | Gratis / berbayar / reservasi (nullable) |
| `description` | `text` | Deskripsi pameran |
| `poster_path` | `string(255)` | Path/URL poster (nullable) |
| `status` | `string(20)` | `draft`, `upcoming`, `ongoing`, `ended` |
| `created_at`, `updated_at` | `timestamp` | Timestamp Laravel |

**2. `artworks` (Galeri Karya)**
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Auto increment |
| `exhibition_id` | `bigint` (FK, nullable) | Relasi ke `exhibitions.id` (`nullOnDelete`) |
| `title` | `string(150)` | Judul karya |
| `slug` | `string(180)` | Unik |
| `artist_name` | `string(120)` | Nama seniman/mahasiswa/dosen |
| `category` | `string(50)` | Kategori karya |
| `medium` | `string(100)` | Bahan/teknik (nullable) |
| `dimensions` | `string(80)` | Ukuran karya (nullable) |
| `year_created` | `integer` | Tahun pembuatan |
| `description` | `text` | Deskripsi & konsep karya |
| `image_path` | `string(255)` | Path/URL foto karya |
| `is_featured` | `boolean` | Tampilkan di beranda (default `false`) |
| `status` | `string(20)` | `draft`, `published` |
| `created_at`, `updated_at` | `timestamp` | Timestamp Laravel |

### Tabel Pendukung Portal
- `users`: akun admin (`id`, `name`, `email`, `password`, `role`, timestamps)
- `news`: berita (`id`, `title`, `slug`, `excerpt`, `content`, `thumbnail_path`, `published_at`, `status`, timestamps)
- `announcements`: pengumuman (`id`, `title`, `slug`, `content`, `category`, `published_at`, `status`, timestamps)
- `study_programs`: program studi (`id`, `name`, `degree`, `accreditation`, `description`, `image_path`, `sort_order`, timestamps)
- `facilities`: fasilitas (`id`, `name`, `location`, `description`, `image_path`, `sort_order`, timestamps)
- `site_settings`: konfigurasi profil (`id`, `key` unik, `value`, timestamps)

---

## 6. Persyaratan Non-Fungsional & Teknis
1. **Responsivitas:** Layout *mobile-first* dengan Tailwind CSS v4; seluruh halaman publik dan admin tampil rapi tanpa *horizontal overflow* pada lebar **360 px** dan **1366 px**.
2. **Semantik & Aksesibilitas:** Menggunakan elemen Semantic HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<dl>`, `<footer>`), atribut `alt` pada gambar, kontras teks yang nyaman dibaca, serta label form yang jelas.
3. **Keamanan:** Proteksi CSRF bawaan Laravel 13, password ter-hash, validasi input sisi server (*Form Request*), pembatasan tipe file gambar (`jpg`, `jpeg`, `png`, `webp`) dan ukuran maksimal (mis. 2 MB), serta `.env` / API key / kredensial tidak pernah diunggah ke GitHub.
4. **Penyimpanan Media (Lokal & Vercel):** Abstraksi path gambar disiapkan agar berjalan baik secara lokal (`storage/app/public`) dan tetap aman saat deploy serverless di Vercel (misalnya menggunakan Supabase Storage atau URL aset publik untuk gambar).
5. **Dokumentasi Prompt & Alur:** Seluruh prompt yang digunakan pada Google Stitch, Antigravity IDE, dan OpenCode disimpan di folder `docs/` sebagai bukti proses pengerjaan.

---

## 7. Kriteria Selesai (Definition of Done)
- [ ] Seluruh fitur dasar portal tampil lengkap di halaman publik (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer).
- [ ] Modul **Galeri Karya** berfungsi penuh: daftar, pencarian, filter kategori/tahun, detail karya, dan CRUD admin.
- [ ] Modul **Agenda Pameran** berfungsi penuh: daftar, filter status jadwal, detail pameran beserta relasi karya terkait, dan CRUD admin.
- [ ] Autentikasi admin berjalan baik (halaman admin tidak dapat diakses sebelum login).
- [ ] Tampilan teruji rapi pada lebar **360 px** (mobile) dan **1366 px** (desktop) tanpa elemen terpotong atau *horizontal scroll*.
- [ ] Migrasi dan *seeder* data contoh (realistis & berbahasa Indonesia) berjalan mulus di MySQL lokal maupun PostgreSQL Supabase.
- [ ] Tidak ada file `.env`, API key, atau kredensial yang masuk ke repositori GitHub.
- [ ] Aplikasi ter-deploy di Vercel dan dapat diakses secara publik tanpa login.
