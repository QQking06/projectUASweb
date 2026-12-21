# Music School App

Sistem informasi sekolah musik berbasis web dengan empat peran pengguna.

## Fitur

| Peran | Fitur |
|---|---|
| Admin | Mengelola pengguna, kursus, kelas, dan pembayaran, serta mengekspor laporan |
| Manajer | Melihat keuangan, performa, statistik, dan presensi, serta mengekspor laporan |
| Instruktur | Melihat jadwal, mengelola siswa, presensi, dan nilai |
| Siswa | Melihat jadwal, nilai, dan riwayat, serta melakukan pembayaran |

## Teknologi

PHP 8.2, Laravel 12, Blade, Tailwind CSS, Vite

## Cara menjalankan

Butuh PHP 8.2 ke atas, Composer, dan Node.js.

```bash
git clone https://github.com/QQking06/Music_School_App.git
cd Music_School_App
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Lalu buka http://localhost:8000/login
