# Portal Resmi LT-IV Aceh

Sistem informasi resmi **Lomba Tingkat Regu Pramuka Penggalang IV (LT-IV) Kwartir Daerah Gerakan Pramuka Aceh** berbasis Laravel 13, Blade, Tailwind CSS v4, dan Alpine.js.

## Kebutuhan Server
- PHP 8.3 atau lebih baru
- MySQL / MariaDB (produksi) atau PostgreSQL
- Composer 2

## Instalasi Produksi
```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force
php artisan optimize
```

Unggah hasil build frontend (`public/build/`) ke direktori `public/build/` pada server.

## Konfigurasi Penting `.env`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_SHOW_DEMO_ACCOUNTS=false`
- `APP_PREVIEW_PASSWORD=` *(isi untuk mengunci situs sementara saat pratinjau internal; kosongkan saat rilis publik)*
- `LT4_ADMIN_PASSWORD=` *(kata sandi awal akun Admin IT `admin@lt4aceh.id`)*
