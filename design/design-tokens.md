# Design Tokens Summary — Portal ISBN

Sumber: Stitch project **ISBN Arts Portal Web UI** (`projects/10048704785648175001`), design system **ISBN — Design System** (`Contemporary Dark Gallery`).

Berkas sumber mentah: [DESIGN.md](DESIGN.md) dan [design-tokens.json](design-tokens.json).

---

## 1. Color Palette

| Token | Hex | Foreground / Pair | Peran |
| :--- | :--- | :--- | :--- |
| `surface-deep` | `#141414` | `#f5f2eb` | Header, navigation bar, footer, admin sidebar, table header |
| `surface` | `#1e1e1e` | `#f5f2eb` | Primary gallery canvas background |
| `surface-card` | `#262626` | `#f5f2eb` | Cards, panels, modals, input fields |
| `surface-hover` | `#2e2e2e` | `#f5f2eb` | Hover state for cards, rows, icon buttons |
| `outline` | `#383838` | — | Hairline `1px` border on cards, inputs, dividers |
| `outline-subtle` | `#2c2c2c` | — | Subtle row dividers inside tables & card footers |
| `on-surface` | `#f5f2eb` | — | Primary text (warm alabaster) |
| `on-surface-muted` | `#b8b2a8` | — | Secondary / muted text *(lihat catatan di bawah)* |
| `primary` | `#10b981` | `#002113` | Primary CTA, active nav indicator, live status dot (emerald) |
| `primary-hover` | `#059669` | `#002113` | Primary hover state (deep emerald) |
| `primary-container` | `#003824` | `#6ffbbe` | Active/published badge background (`Sedang Berlangsung`, `Published`) |
| `secondary` | `#c8a97e` | `#281800` | Editorial metadata, dates, years, fine dividers (muted brass) — **bukan untuk fill tombol utama** |
| `secondary-container` | `#402d0c` | `#ffddb0` | Upcoming badge background (`Akan Datang`) |
| `error` | `#ff5449` | `#410002` | Error / destructive validation state |

> **Catatan Sinkronisasi dengan `AGENTS.md`:** Di `AGENTS.md` tertulis teks sekunder `#a8a29e`, sedangkan pada Stitch Design System (setelah revisi kontras) `on-surface-muted` diperbarui ke `#b8b2a8` untuk keterbacaan lebih tinggi di atas `#1e1e1e`. Token lain (`#1e1e1e`, `#141414`, `#262626`, `#383838`, `#f5f2eb`, `#10b981`, `#059669`, `#c8a97e`) selaras.

---

## 2. Typography

Dua keluarga font (disertai `tabular-nums` untuk tanggal, tahun, dimensi, dan angka statistik):

- **Editorial Serif (`font-headline`):** `Playfair Display`
- **UI & Body Sans (`font-body`, `font-title`, `font-label`):** `Plus Jakarta Sans`

| Token | Family | Size | Weight | Line Height | Letter Spacing | Catatan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Playfair Display | `56px` | `600` | `64px` | `-0.5px` | Hero title desktop |
| `display-lg-mobile` | Playfair Display | `32px` | `600` | `38px` | `-0.25px` | Hero title mobile (`360 px`) |
| `headline-lg` | Playfair Display | `40px` | `600` | `48px` | `-0.25px` | Section heading desktop / stat figure |
| `headline-lg-mobile` | Playfair Display | `28px` | `600` | `34px` | `-0.2px` | Section heading mobile (`360 px`) |
| `headline-md` | Playfair Display | `28px` | `500` | `36px` | `-0.15px` | Sub-section heading |
| `headline-sm` | Playfair Display | `22px` | `500` | `28px` | `0px` | Artwork card title |
| `title-lg` | Plus Jakarta Sans | `18px` | `600` | `26px` | `0px` | Card title (program studi, dsb.) |
| `title-md` | Plus Jakarta Sans | `16px` | `600` | `24px` | `0px` | Compact title |
| `body-lg` | Plus Jakarta Sans | `16px` | `400` | `28px` | `0.15px` | Editorial body copy |
| `body-md` | Plus Jakarta Sans | `14px` | `400` | `24px` | `0.15px` | Default UI & card body copy |
| `label-lg` | Plus Jakarta Sans | `14px` | `500` | `20px` | `0.2px` | Buttons & CTA links |
| `label-md` | Plus Jakarta Sans | `13px` | `500` | `18px` | `0.35px` | Badges, form labels, table headers |
| `label-sm` | Plus Jakarta Sans | `12px` | `500` | `16px` | `0.45px` | Fine metadata / captions |

---

## 3. Spacing & Layout Grid

Basis grid `8px` dengan half-step `4px`:

| Token | Value | Penggunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Micro-alignment & gap label ke input |
| `gutter-sm` | `8px` | Jarak ikon–teks, gap antar elemen kecil |
| `gutter-md` | `16px` | Padding input, sel tabel, card body ringkas |
| `gutter-lg` | `24px` | Padding kartu utama, grid gutter |
| `gutter-xl` | `32px` | Jarak antar kolom besar |
| `section` | `64px` | Jarak vertikal antar seksi halaman |
| `page-margin` | `24px` | Margin horizontal dasar |

### Layout Notes
- **Desktop target:** `1366 px` viewport dengan kontainer utama `max-w-[1280px]` dan whitespace kiri-kanan yang lega.
- **Mobile target:** `360 px` viewport (pada kanvas Stitch mobile dirender pada lebar `390 px` sebagai acuan perangkat). Semua grid, tabel, dan navigasi wajib kolaps rapi ke 1 kolom dengan drawer mobile Alpine.js tanpa *horizontal overflow*.
- **Elevation & Depth:** Mengandalkan tonal layering (`#141414` → `#1e1e1e` → `#262626`) dan border hairline `1px solid #383838`, bukan drop shadow berat atau glassmorphism blur.

---

## 4. Border Radius & Shapes

| Token | Value | Penggunaan |
| :--- | :--- | :--- |
| `sm` | `4px` | Bingkai foto karya seni (tajam/arsitektural `2px–4px`) |
| `DEFAULT` | `6px` | Tombol, input field |
| `md` | `8px` | Kartu, panel, tabel container |
| `lg` | `12px` | Kontainer besar / modal |
| `xl` | `16px` | Feature banner / surface besar |
| `full` | `9999px` | Status pill & filter chips |

---

## 5. Motion & Micro-interactions

| Token | Duration | Timing Function | Penggunaan |
| :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `ease-out` | Hover warna, opacity, border, subtle image scale (`scale-[1.02]`) |
| `surface-enter` | `250ms` | `cubic-bezier(0.2, 0, 0, 1)` | Drawer mobile masuk / modal tampil |
| `surface-exit` | `150ms` | `cubic-bezier(0.3, 0, 1, 1)` | Drawer mobile / modal menutup |

---

## 6. Voice, Content & Iconography
- Bahasa antarmuka: **Bahasa Indonesia** formal kuratorial (Title Case untuk navigasi/judul/CTA, sentence case untuk deskripsi).
- Format tanggal Indonesia (`12–28 Jan 2027`, `15 Desember 2026`).
- Ikon pada komponen kanonik menggunakan **Material Symbols Outlined** (`zoom_in`, `add`, `palette`, `arrow_forward`, `image`, `search`).
- Larangan desain: tidak menggunakan latar `#000000` murni, blob neon, atau teks placeholder Bahasa Inggris (catatan: pada `table.html` kanonik dari Stitch tertulis badge `"Published"` — di implementasi Laravel wajib dilokalkan ke Bahasa Indonesia seperti `"Terbit"` / `"Draf"`).
