# Prompt Desain Google Stitch — Portal Institut Seni dan Budaya Nusantara (ISBN)

Dokumen ini menyimpan prompt desain utama dan catatan revisi (minimal 2 kali revisi) untuk pengerjaan Tugas 2 dan Tugas 4 di Google Stitch.

---

## Prompt Utama (Versi 1 — Desain Awal)

Design a modern, editorial, Indonesian-language university portal web UI for **Institut Seni dan Budaya Nusantara (ISBN)** — an art and culture higher education institution.

### Visual Direction (Contemporary Dark Gallery)
- **Theme:** Refined dark museum gallery aesthetic so vibrant artwork photography stands out.
- **Color Palette:**
  - Primary Background: `#1e1e1e` (charcoal)
  - Deep Section / Header Canvas: `#141414` (obsidian)
  - Cards & Elevated Surfaces: `#262626` with crisp hairline border `#383838`
  - Primary Text: `#f5f2eb` (warm alabaster)
  - Secondary / Muted Text: `#a8a29e`
  - Primary Accent (CTA, active nav, status badges): `#10b981` (emerald), hover `#059669`
  - Editorial Secondary Accent (dates, year tags, fine dividers): `#c8a97e` (muted brass/gold)
- **Typography:** Editorial serif display font (`Cormorant Garamond` or `Playfair Display`) for hero and section headings paired with clean sans-serif (`Plus Jakarta Sans` or `Inter`) for body text, filters, and metadata.
- **Language:** All visible UI labels, navigation, headings, buttons, badges, and sample copy MUST be written in **Bahasa Indonesia**.
- **Responsive Target:** Design cleanly for **Desktop 1366 px** width and ensure every grid, table, and navigation collapses naturally into a clean single-column layout for **Mobile 360 px** (hamburger drawer navigation, zero horizontal overflow).

### Required Pages & Sections

#### 1. Beranda (`/`)
- **Top Navigation Bar:** ISBN typographic logo + subtle emblem, menu links (`Beranda`, `Profil`, `Program Studi`, `Fasilitas`, `Galeri Karya`, `Agenda Pameran`, `Berita`), and compact `Login Admin` button.
- **Hero Section:** Asymmetric split or full-bleed dark editorial banner highlighting a contemporary exhibition artwork, short institutional tagline (*"Merawat Tradisi, Merayakan Ekspresi Kontemporer"*), concise description, and two CTAs: primary emerald button `Jelajahi Galeri` and outlined button `Agenda Pameran`.
- **Sambutan Rektor:** Rector portrait card alongside quote, name, and title.
- **Visi & Misi:** Clean two-column editorial layout featuring Vision statement and numbered Mission items.
- **Program Studi:** Card grid (3 columns on desktop, 1 column on mobile) showcasing arts programs (`Seni Rupa Murni`, `Kriya`, `Desain Komunikasi Visual`, `Seni Tari`, `Seni Musik`, `Kajian Film & Media`) with degree & accreditation tags (e.g., `S1 · Unggul`).
- **Sorotan Galeri Karya (Featured Artworks Module):** Asymmetric gallery grid displaying 6 student/faculty artworks with title, artist name, category tag, year created, and `Lihat Semua Karya` link.
- **Agenda Pameran Terdekat (Exhibitions Module):** Horizontal highlight cards showing poster thumbnail, date badge (`12–28 Jan 2027`), venue, curator name, status badge (`Sedang Berlangsung` in emerald / `Akan Datang` in gold), and `Lihat Semua Pameran` link.
- **Fasilitas Kampus:** Clean photo grid for `Galeri Kampus`, `Studio Lukis`, `Teater Pertunjukan`, `Studio Rekaman`, `Bengkel Kriya`, and `Perpustakaan Seni`.
- **Berita & Pengumuman:** Two-column split — left column for latest news cards with thumbnails, right column for clean list of campus announcements with dates and category badges.
- **Footer:** Campus address, official contact, visiting hours, quick navigation links, social media icons, and copyright `© 2026 Institut Seni dan Budaya Nusantara`.

#### 2. Galeri Karya (`/galeri`) & Detail Karya (`/galeri/{slug}`)
- **Index Page (`/galeri`):** Minimalist page header, search bar (*"Cari judul karya atau nama seniman..."*), category filter pills (`Semua`, `Seni Rupa`, `Patung`, `Kriya`, `Fotografi`, `Instalasi`, `Multimedia`), year dropdown filter, and responsive artwork card grid (3–4 columns desktop, 1 column mobile).
- **Detail Page (`/galeri/{slug}`):** Large high-contrast artwork viewer with subtle zoom button, structured curatorial metadata list (`Seniman`, `Kategori`, `Media/Bahan`, `Dimensi`, `Tahun`, `Pameran Terkait`), curatorial description, and related artworks strip.

#### 3. Agenda Pameran (`/pameran`) & Detail Pameran (`/pameran/{slug}`)
- **Index Page (`/pameran`):** Search input, status filter tabs (`Semua`, `Sedang Berlangsung`, `Akan Datang`, `Selesai`), and editorial poster cards displaying schedule dates, venue, curator, ticket info, and status pill.
- **Detail Page (`/pameran/{slug}`):** Poster header banner, structured event details (`Jadwal`, `Jam Kunjungan`, `Lokasi`, `Kurator`, `Tiket`), full exhibition description, and linked grid of exhibited artworks (`Karya dalam Pameran Ini`).

#### 4. Panel Admin Dashboard (`/admin` — Konsep Ringkas)
- **Dark Sidebar Navigation:** `Dashboard`, `Galeri Karya`, `Agenda Pameran`, `Berita`, `Pengumuman`, `Program Studi`, `Fasilitas`, `Profil Kampus`, `Keluar`.
- **Overview Cards:** 4 metric cards (`Total Karya`, `Pameran Aktif & Mendatang`, `Berita Terbit`, `Pengumuman Aktif`) plus quick action button `+ Tambah Karya`.
- **Data Table Preview:** Clean table for managing `Galeri Karya` with thumbnail, title, artist, category, status toggle (`Published`/`Draft`), and icon actions (`Edit`, `Hapus`).

---

## Rencana & Catatan Revisi Google Stitch (Tugas 4 — Minimal 2 Kali Revisi)

Catat setiap revisi yang benar-benar kamu jalankan di Google Stitch beserta hasil tangkapan layarnya di bawah ini.

### Revisi 1 — Keterbacaan, Kontras & Responsivitas Mobile (360 px)
- **Prompt Revisi:**
  `Refine the typography spacing and contrast across the dark charcoal surfaces (#1e1e1e). Ensure all body text meets high readability using #f5f2eb and #b8b2a8, make artwork metadata badges slightly larger with clearer padding, and add a dedicated Mobile 360px view of the Home page and Gallery index showing the hamburger drawer navigation and single-column artwork cards.`
- **Ringkasan Perubahan (isi setelah dijalankan):**
- **File Screenshot Bukti:** `docs/screenshots/stitch-revisi-1.png`

### Revisi 2 — Penguatan Modul Khusus (Galeri Karya & Agenda Pameran)
- **Prompt Revisi:**
  `Enhance the visual hierarchy of the Galeri Karya detail page and Agenda Pameran cards. Add a clear status badge system (emerald #10b981 for "Sedang Berlangsung", muted brass #c8a97e for "Akan Datang", slate gray for "Selesai") on exhibition cards, add a clean "Karya yang Dipamerkan" linked section on the exhibition detail screen, and refine the admin data table with search bar, category filter, and featured star toggle.`
- **Ringkasan Perubahan (isi setelah dijalankan):**
- **File Screenshot Bukti:** `docs/screenshots/stitch-revisi-2.png`
