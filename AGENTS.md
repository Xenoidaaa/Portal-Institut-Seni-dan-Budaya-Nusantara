# AGENTS.md — Portal Institut Seni dan Budaya Nusantara (ISBN)

## 1. Identitas & Konteks Proyek
- **Nomor Project:** 7 (Institut Seni dan Budaya)
- **Nama Institusi:** Institut Seni dan Budaya Nusantara (ISBN)
- **Referensi Utama:** `docs/PRD.md`
- **Modul Khusus (Wajib & Pembeda Penilaian):**
  1. Galeri Karya (`artworks`)
  2. Agenda Pameran (`exhibitions`)
- **Fitur Dasar Wajib:** Hero, sambutan rektor, visi-misi, program studi, fasilitas, berita, pengumuman, dan footer.

## 2. Stack Teknologi Wajib
- **Backend:** Laravel 13 (PHP 8.3+; disarankan PHP 8.4 agar seluruh dependensi aman)
- **Templating & Interaktivitas:** Blade + Alpine.js
- **Styling:** Tailwind CSS v4 (pendekatan *mobile-first*)
- **Database Lokal:** MySQL
- **Database Produksi:** PostgreSQL (Supabase)
- **Deployment Online:** Vercel

## 3. Arsitektur & Konvensi Kode
- **Kejelasan untuk Demo:** Gunakan pola standar Laravel yang mudah dibaca dan dijelaskan (Controller ramping, Eloquent Model, Form Request untuk validasi, Blade Components untuk bagian berulang). Hindari abstraksi berlebihan yang tidak diperlukan.
- **Kompatibilitas MySQL & PostgreSQL:**
  - Hindari tipe kolom `ENUM` spesifik database di migration; gunakan `string(20)` dan validasi nilai yang diizinkan pada Form Request / Rule.
  - Gunakan query builder/Eloquent standar; hindari fungsi raw SQL khusus MySQL (seperti `DATE_FORMAT` atau `IFNULL`).
- **Struktur Modul:**
  - Route publik: `/`, `/profil`, `/program-studi`, `/fasilitas`, `/galeri`, `/galeri/{slug}`, `/pameran`, `/pameran/{slug}`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`.
  - Route admin (dilindungi middleware `auth`): `/admin`, `/admin/artworks`, `/admin/exhibitions`, `/admin/news`, `/admin/announcements`, `/admin/study-programs`, `/admin/facilities`, `/admin/settings`.
  - Tidak ada registrasi publik; akun admin dibuat melalui Seeder.
- **Pengelolaan Media:** Siapkan helper/accessor path gambar agar bekerja baik dengan penyimpanan lokal (`storage/app/public`) maupun URL eksternal/Supabase Storage saat deploy serverless di Vercel.

## 4. Standar UI/UX & Responsivitas
- **Target Viewport Wajib:** Rapi tanpa *horizontal overflow* atau elemen terpotong pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- **Semantic HTML5:** Prioritaskan `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<dl>`, dan `<footer>` daripada `<div>` berlebih.
- **Aksesibilitas:** Setiap gambar wajib memiliki `alt`, input form memiliki `<label>` terhubung, dan kontras teks terhadap latar belakang harus nyaman dibaca.
- **Bahasa Antarmuka:** Seluruh teks UI, label tombol, pesan validasi, dan data seeder menggunakan **Bahasa Indonesia** yang natural dan profesional.

## 5. Arah Desain Visual (Contemporary Dark Gallery)
- **Nuansa:** Galeri seni kontemporer gelap yang tenang dan editorial agar fotografi karya seni menonjol.
- **Palet Warna:**
  - Latar utama: `#1e1e1e` (charcoal gallery)
  - Latar seksi/kanvas dalam: `#141414` (obsidian)
  - Permukaan kartu/panel: `#262626` dengan border tipis `#383838`
  - Teks utama: `#f5f2eb` (warm alabaster)
  - Teks sekunder: `#a8a29e` (stone gray)
  - Aksen interaktif/status aktif: `#10b981` (emerald) dan `#059669` (deep emerald untuk hover)
  - Aksen kuratorial halus: `#c8a97e` (muted brass/gold untuk label kecil, tahun, dan aksen tipis)
- **Tipografi:** Padukan font serif editorial untuk judul besar (mis. *Playfair Display* / *Cormorant Garamond*) dengan sans-serif bersih untuk teks isi dan UI (mis. *Plus Jakarta Sans* / *Inter*).

## 6. Alur Google Stitch MCP & Dokumentasi
- Sebelum menulis kode UI halaman, ambil desain yang telah diekspor di folder `design/` atau melalui Stitch MCP.
- Ikuti tata letak, hierarki, dan token warna dari desain Stitch. Jika ada token warna atau komponen yang belum terdefinisi, tanyakan terlebih dahulu sebelum membuat token baru.
- **Bukti Prompt:** Catat setiap prompt signifikan yang dipakai untuk desain maupun frontend di dalam folder `docs/`.

## 7. Keamanan & Aturan Git (Wajib)
- **Dilarang keras** mengunggah file `.env`, API key Stitch, password database, atau kredensial apa pun ke GitHub.
- Selalu gunakan proteksi CSRF bawaan Laravel (`@csrf`), hashing password (`Hash::make`), validasi tipe/ukuran unggahan gambar (`jpg,jpeg,png,webp`, maks 2 MB), dan escaping output Blade (`{{ }}`).
