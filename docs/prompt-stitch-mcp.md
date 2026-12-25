# Arsip Prompt MCP Stitch — Portal Institut Seni dan Budaya Nusantara (ISBN)

Dokumen ini menyimpan arsip prompt yang digunakan pada **Tugas 6** untuk menghubungkan MCP Google Stitch ke **Antigravity IDE** dan mengekspor aset desain proyek **ISBN Arts Portal Web UI** ke dalam folder `design/`.

- **Tanggal Pelaksanaan:** 25 Desember 2026
- **Proyek Stitch:** `ISBN Arts Portal Web UI`
- **IDE / Agen:** Antigravity IDE (MCP Server: `stitch`)
- **Folder Target Ekspor:** `senibudaya/design/`
- **Referensi PRD:** `docs/PRD.md`

---

## 1. Prompt Pengecekan Koneksi & Daftar Proyek Stitch

Digunakan untuk memastikan server MCP Stitch berhasil terhubung ke Antigravity IDE dan membaca daftar proyek pada akun Google Stitch.

```text
List my Stitch projects

## 2. Prompt Ekspor Awal Desain & Token ke design/

Inspect all screens and design details of the Stitch project "ISBN Arts Portal Web UI".
Export all screens (HTML/markup, styles, and available assets/images) plus a design tokens summary (colors, typography, spacing, layout notes) into the `design/` folder in this workspace (`senibudaya/design/`).
Create a `design/README.md` listing each exported screen, its file path, and its corresponding page/module from `docs/PRD.md`.
Do NOT save any API keys, tokens, or `.env` values inside `design/` or any project file.

## 3. Prompt Pengecekan Ulang Setelah Reload Window
List Stitch Projects

## 4. Prompt Konfirmasi Unduhan Layar & Thumbnail ke design/screens/
Yes, go ahead and download the 8 pending screen HTML files and the project thumbnail from "ISBN Arts Portal Web UI" into `design/screens/` sequentially, then update `design/README.md`. Do NOT save any API keys, auth tokens, or signed download URLs into any file.


