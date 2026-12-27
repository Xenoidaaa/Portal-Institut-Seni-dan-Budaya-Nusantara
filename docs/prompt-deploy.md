# Prompt Persiapan Deployment (Supabase PostgreSQL + Vercel Docker/FrankenPHP) — Portal ISBN

Siapkan proyek **Laravel 13 Portal Institut Seni dan Budaya Nusantara (ISBN)** agar siap di-deploy ke **Vercel** (Container preset / Docker + FrankenPHP) dengan database **Supabase PostgreSQL**.

## Referensi Wajib
Baca terlebih dahulu:
- `AGENTS.md`, `composer.json`, `package.json`, `vite.config.js`
- `bootstrap/app.php`, `config/database.php`, `routes/web.php`
- `database/seeders/AdminUserSeeder.php`
- `resources/css/app.css`

## File & Perubahan yang Harus Dibuat

### 1. `Caddyfile` (root proyek)
Konfigurasi FrankenPHP mengikuti kontrak port Vercel:
- Site address `:{$PORT:80}`
- `root * /app/public`
- `encode zstd gzip`
- `php_server`

### 2. `Dockerfile` (root proyek, multi-stage)
Buat image produksi yang ramping dan aman (Laravel 13 butuh PHP 8.3–8.5; Vite 7 butuh Node.js 20.19+/22.12+):
- **Stage `vendor` (`composer:2`):** salin `composer.json` dan `composer.lock`, jalankan `composer install --no-dev --no-scripts --prefer-dist --no-interaction --ignore-platform-reqs` agar layer cache dependensi tetap awet.
- **Stage `assets` (`node:22-slim`):** salin `package.json`, `package-lock.json`, sumber CSS/JS, `resources/views`, `vite.config.js`, serta folder `vendor/` dari stage sebelumnya (agar `@source` Tailwind v4 ke view pagination Laravel terbaca), lalu jalankan `npm ci && npm run build`.
- **Stage `runtime` (`dunglas/frankenphp:1-php8.4-bookworm`):**
  - Gunakan `cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"`.
  - Pasang ekstensi PHP yang diperlukan via `install-php-extensions`: minimal `pdo_pgsql`, `pgsql`, `intl`, `zip`, `opcache`.
  - Salin kode aplikasi (tanpa file lokal sensitif), salin `vendor/` dan `public/build/` dari stage sebelumnya, lalu jalankan `composer dump-autoload --optimize --no-dev` agar *package discovery* Laravel berjalan.
  - **Jangan** jalankan `php artisan config:cache` di dalam `Dockerfile` maupun entrypoint karena setiap instance di Vercel harus membaca runtime Environment Variables.
  - Salin `Caddyfile` dengan `COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile`, jalankan `setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp`, dan `chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy`.
  - Set `ENV PORT=80 APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr`.
  - Jalankan sebagai `USER www-data` dengan `CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]`.

### 3. `.dockerignore` (root proyek)
Kecualikan folder/file berikut agar image tetap ramping dan aman:
- `.git`, `.github`, `.env`, `.env.*`, `mcp_config.json`, `node_modules`, `vendor`, `public/build`, `public/hot`, `public/storage`, `design`, `docs`, `frontend`, `tests`, `storage/logs/*`, `storage/framework/cache/data/*`, `storage/framework/sessions/*`, `storage/framework/views/*`, `database/*.sqlite`, `README.md`, `AGENTS.md`, `phpunit.xml`, `.vscode`, `.idea`.

### 4. `vercel.json` (root proyek)
Set `"framework": "container"` agar Vercel memprioritaskan build dari `Dockerfile` daripada auto-detect framework lain dari `package.json`.

### 5. Penyesuaian Laravel untuk Proxy & Supabase
- **`bootstrap/app.php`:** tambahkan `$middleware->trustProxies(at: '*');` di dalam `->withMiddleware(...)` (tanpa menghapus alias `'admin'` maupun `redirectTo(...)` yang sudah ada) agar skema HTTPS di belakang reverse proxy Vercel terbaca dengan benar. Beri komentar singkat agar nilainya dibatasi ke IP proxy spesifik bila suatu saat dipindah ke server origin langsung.
- **`config/database.php` (blok `'pgsql'`):** pastikan `'search_path' => env('DB_SCHEMA', 'public')` (default tetap `public` untuk dev lokal, nanti di Vercel diset ke `laravel`) dan `'sslmode' => env('DB_SSLMODE', 'prefer')` (nanti di Vercel diset ke `require`).
- **`config/admin.php` & `database/seeders/AdminUserSeeder.php`:** pindahkan pembacaan `env('ADMIN_NAME')`, `env('ADMIN_EMAIL')`, dan `env('ADMIN_PASSWORD')` ke `config/admin.php`, lalu ubah `AdminUserSeeder` agar membaca dari `config('admin.*')` (tetap pertahankan kredensial dummy default untuk dev lokal, jangan hardcode password produksi).
- Pastikan route `/up` bawaan Laravel 13 tetap tersedia untuk pengecekan kesehatan aplikasi.

## Batasan
- **Jangan** membaca, mengubah, atau menampilkan isi `.env`.
- **Jangan** mengubah `design/`, `docs/`, atau `frontend/`.
- **Jangan** menjalankan `migrate:fresh` atau mengubah database MySQL lokal.
- Setelah selesai, jalankan `php artisan test --filter=AdminPanelTest`, `npm run build`, dan `php artisan config:clear`, lalu laporkan seluruh file baru/diubah dan verifikasi tidak ada syntax error.
