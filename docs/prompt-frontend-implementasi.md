# Prompt & Catatan Implementasi Frontend Statis — Portal ISBN

> **Catatan:** Berkas `docs/prompt-frontend.md` yang disebutkan dalam instruksi tidak ditemukan di repositori (termasuk riwayat Git dan seluruh cabang). Implementasi halaman publik statis di folder `frontend/` dikerjakan berdasarkan `AGENTS.md`, `docs/PRD.md`, `docs/prompt-desain.md`, `docs/prompt-stitch-mcp.md`, serta ekspor desain di folder `design/` (Stitch).

---

## Prompt Implementasi yang Digunakan

```text
Bangun halaman publik HTML statis untuk Portal Institut Seni dan Budaya Nusantara (ISBN)
di folder frontend/ berdasarkan PRD, AGENTS.md, dan ekspor desain Stitch di folder design/.

Ketentuan:
- Gaya visual Contemporary Dark Gallery: latar #1e1e1e / #141414, kartu #262626 dengan
  border #383838, teks #f5f2eb, aksen emerald #10b981 dan brass #c8a97e.
- Tipografi editorial Playfair Display untuk judul dan Plus Jakarta Sans untuk isi/UI.
- Seluruh teks antarmuka dalam Bahasa Indonesia yang natural dan profesional.
- Halaman publik: Beranda, Profil, Program Studi, Fasilitas, Galeri Karya + 7 detail karya,
  Agenda Pameran + 4 detail pameran, Berita + 6 detail berita, Pengumuman + 4 detail
  pengumuman, halaman 404, serta pratinjau statis Login Admin dan Dashboard Admin.
- Modul Galeri Karya: pencarian judul/seniman, pill kategori (Semua, Seni Rupa, Patung,
  Kriya, Fotografi, Instalasi, Multimedia), filter tahun, hitungan hasil, dan empty state.
  Detail karya: viewer besar, lightbox perbesar, metadata kuratorial, catatan kuratorial,
  dan karya terkait.
- Modul Agenda Pameran: tab status (Semua, Sedang Berlangsung, Akan Datang, Selesai),
  pencarian judul/kurator, hitungan hasil, dan empty state. Detail pameran: poster, status,
  jadwal, jam kunjungan, lokasi, kurator, tiket, deskripsi, dan grid karya terkait.
- Navigasi mobile berupa drawer hamburger; rapi tanpa horizontal overflow pada 360 px dan
  1366 px; HTML5 semantik; semua gambar memiliki alt; semua input memiliki label.
- Tanpa dependensi CDN wajib: CSS kustom (token desain) dan JavaScript vanilla, ikon SVG
  inline, gambar lokal hasil optimasi di frontend/assets/images/.
```

## Struktur Hasil

```text
frontend/
├── index.html, profil.html, program-studi.html, fasilitas.html
├── galeri.html, pameran.html, berita.html, pengumuman.html
├── admin-login.html, 404.html
├── admin/index.html                  (pratinjau statis dashboard)
├── galeri/{slug}.html                (7 karya)
├── pameran/{slug}.html               (4 pameran)
├── berita/{slug}.html                (6 berita)
├── pengumuman/{slug}.html            (4 pengumuman)
└── assets/
    ├── css/style.css                 (token desain + komponen)
    ├── js/app.js                     (drawer, filter, lightbox, paginasi)
    ├── favicon.svg
    └── images/                       (23 gambar lokal teroptimasi)
```

## Catatan Teknis

- **Komentar pada kode:** Komentar dan nama kelas CSS menggunakan Bahasa Indonesia/Inggris teknis seperlunya agar mudah dijelaskan saat demo.
- **Data statis:** Konten karya, pameran, program studi, fasilitas, berita, dan pengumuman disiapkan sebagai data contoh yang konsisten dengan PRD dan ekspor desain. Pada tahap Laravel, data ini akan digantikan Eloquent Model dan Blade Component.
- **Form Login Admin:** Hanya pratinjau statis (`admin-login.html` → `admin/index.html`). Autentikasi sesungguhnya wajib diproses di server Laravel dengan proteksi CSRF dan `Hash::make`, tanpa registrasi publik.
- **Tautan sosial footer:** Diarahkan ke platform umum dengan `rel="noopener noreferrer"` karena akun resmi belum tersedia; ganti dengan URL resmi saat deploy.
- **Pengujian:** Diverifikasi otomatis dengan Chrome headless (emulasi viewport 360 px dan 1366 px): tidak ada horizontal overflow, tidak ada tautan/gambar rusak, tidak ada error JavaScript, serta seluruh interaksi filter, pencarian, paginasi, drawer, dan lightbox berfungsi.
