# Stitch Design Export — Portal ISBN

Ekspor desain dari proyek Google Stitch **ISBN Arts Portal Web UI** (`projects/10048704785648175001`, tipe `DESIGN_V2`, visibilitas `PRIVATE`).

> **Keamanan:** Tidak ada API key, token autentikasi, kredensial, `.env`, maupun signed download URL yang disimpan di dalam folder `design/`. Tiga URL gambar eksternal `lh3.googleusercontent.com/aida/...` yang semula ada di `beranda-desktop.html` telah dibersihkan menjadi `about:blank#stitch-image-removed-1..3` (lihat catatan di bawah).

---

## 1. Status Ekspor

- **Design System & Token (`ISBN — Design System`):** ✅ Diekspor lengkap (`DESIGN.md`, `design-tokens.json`, `design-tokens.md`, dan 5 komponen kanonik di `components/`).
- **HTML Layar (`screens/*.html`):** ✅ Seluruh 8 layar berhasil diunduh secara berurutan. Sebagian besar gambar/aset karya tertanam langsung sebagai *inline* `data:image/...;base64,...` di dalam HTML sehingga dapat dirender secara lokal.
- **Thumbnail Proyek:** ✅ Diekspor ke [screens/project-thumbnail.png](screens/project-thumbnail.png) (`2560×1600`, PNG, 824 KB).
- **Screenshot Per Layar:** ℹ️ Metadata `list_screens` dan `get_screen` dari Stitch mengembalikan field `screenshot: {}` kosong pada seluruh 8 layar; hanya `thumbnailScreenshot` tingkat proyek yang tersedia.

---

## 2. Design System & Komponen Kanonik

| File | Sumber Stitch | Deskripsi |
| :--- | :--- | :--- |
| [DESIGN.md](DESIGN.md) | `ISBN — Design System` (`designMd`) | Dokumentasi sistem desain *Contemporary Dark Gallery* |
| [design-tokens.json](design-tokens.json) | `ISBN — Design System` (`tokens`) | Token terstruktur (warna, tipografi, spacing, radius) |
| [design-tokens.md](design-tokens.md) | Ringkasan terstruktur | Ringkasan token, layout notes, dan catatan sinkronisasi `AGENTS.md` |
| [components/badge.html](components/badge.html) | `components/badge.html` | Varian status: `Sedang Berlangsung`, `Akan Datang`, `Selesai` |
| [components/button.html](components/button.html) | `components/button.html` | Varian: primary, secondary, disabled, icon, with-icon |
| [components/card.html](components/card.html) | `components/card.html` | Varian: elevated (statistik), action (prodi), interactive (karya) |
| [components/input-field.html](components/input-field.html) | `components/input-field.html` | Varian: text input (label + hint), search input |
| [components/table.html](components/table.html) | `components/table.html` | Varian: standard admin data table |

---

## 3. Daftar Layar Stitch & Pemetaan ke `docs/PRD.md`

| No | Judul Layar Stitch | Stitch Screen / File ID | Viewport | File Export | Ukuran & Aset | Route / Modul `docs/PRD.md` | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Beranda — Portal ISBN | `node_537894738943161339` | Desktop (`1366×6532`) | [screens/beranda-desktop.html](screens/beranda-desktop.html) | 10.26 MB (`11` inline base64 img; 3 signed URL dibersihkan) | `/` — Beranda (Hero, Sambutan Rektor, Visi-Misi, Program Studi, Fasilitas, Sorotan Galeri, Sorotan Pameran, Berita, Pengumuman, Footer) | ✅ Exported |
| 2 | Beranda (Mobile 360px) | `node_6517044820397249159` | Mobile (`390×2978`) | [screens/beranda-mobile.html](screens/beranda-mobile.html) | 3.74 MB (`4` inline base64 img) | `/` — Beranda Mobile (drawer Alpine.js, single-column layout target 360 px) | ✅ Exported |
| 3 | Galeri Karya (/galeri) | `node_12332389657937626465` | Desktop (`1366×1513`) | [screens/galeri-desktop.html](screens/galeri-desktop.html) | 5.74 MB (`6` inline base64 img) | `/galeri` — Modul Khusus: Galeri Karya (`artworks`), pencarian & filter kategori/tahun | ✅ Exported |
| 4 | Galeri Karya (Mobile 360px) | `node_9361599028448348438` | Mobile (`390×2067`) | [screens/galeri-mobile.html](screens/galeri-mobile.html) | 2.96 MB (`3` inline base64 img) | `/galeri` — Modul Khusus: Galeri Karya Mobile (1 kolom, filter responsif) | ✅ Exported |
| 5 | Detail Karya (/galeri/{slug}) | `node_13327345289197684467` | Desktop (`1366×1545`) | [screens/detail-karya-desktop.html](screens/detail-karya-desktop.html) | 4.87 MB (`5` inline base64 img) | `/galeri/{slug}` — Detail Karya (viewer/zoom, metadata kuratorial, tautan pameran terkait) | ✅ Exported |
| 6 | Agenda Pameran (/pameran) | `node_921460668794213611` | Desktop (`1366×1299`) | [screens/pameran-desktop.html](screens/pameran-desktop.html) | 3.71 MB (`4` inline base64 img) | `/pameran` — Modul Khusus: Agenda Pameran (`exhibitions`), filter status waktu & pencarian | ✅ Exported |
| 7 | Detail Pameran (/pameran/{slug}) | `node_5796529824340009259` | Desktop (`1366×1362`) | [screens/detail-pameran-desktop.html](screens/detail-pameran-desktop.html) | 3.84 MB (`4` inline base64 img) | `/pameran/{slug}` — Detail Pameran (poster, jadwal, kurator, lokasi, tiket, relasi karya `artworks`) | ✅ Exported |
| 8 | Panel Admin Dashboard (/admin) | `node_6440201991227978297` | Desktop (`1366×1024`) | [screens/admin-dashboard-desktop.html](screens/admin-dashboard-desktop.html) | 4.92 MB (`5` inline base64 img) | `/admin` — Panel Admin (ringkasan statistik, navigasi sidebar CRUD, preview tabel `artworks`) | ✅ Exported |
| — | Thumbnail Proyek | `10480115727256453417` | `2560×1600` (PNG) | [screens/project-thumbnail.png](screens/project-thumbnail.png) | 824 KB | Pratinjau proyek **ISBN Arts Portal Web UI** | ✅ Exported |

---

## 4. Catatan Pembersihan URL & Implementasi

1. **Tiga URL bertanda tangan di [screens/beranda-desktop.html](screens/beranda-desktop.html)** telah diganti dengan `about:blank#stitch-image-removed-1..3` agar tidak menyimpan URL sementara/bertanda tangan dari Stitch:
   - `Studio Lukis ISBN` (`data-stitch-original-src="4387bbb6daad0e15===../../images/facility_studio.jpg"`)
   - `Teater Pertunjukan ISBN` (`data-stitch-original-src="57205f46dd3a6f22===../../images/facility_theater.jpg"`)
   - `Simposium Seni Rupa Nusantara` (`data-stitch-original-src="431ded3a98dcce63===../../images/news_thumb_1.jpg"`)
2. **Audit keamanan:** Pemeriksaan di seluruh file `.html`, `.md`, dan `.json` di `design/` memastikan tidak ada API key, Bearer token, maupun URL `googleusercontent.com` / `storage.googleapis.com` / `stitch.withgoogle.com` yang tersimpan (di luar base64 gambar).
3. **Ukuran repositori:** Total ukuran `design/screens/` sekitar ~40.8 MB karena gambar tertanam sebagai base64 di HTML. Sebelum commit ke GitHub, pertimbangkan apakah aset gambar perlu diekstrak ke file terpisah (`public/images/` atau storage) atau diabaikan via `.gitignore` agar ukuran repo tetap ringan.
4. **Cakupan layar:** Halaman `/profil`, `/program-studi`, `/fasilitas`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`, serta halaman CRUD admin lainnya belum memiliki layar terpisah di proyek Stitch; implementasinya mengikuti `ISBN — Design System` dan komponen kanonik di `design/components/`.
