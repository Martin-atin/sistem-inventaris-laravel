# Sistem Inventaris Barang

Aplikasi web pengelolaan inventaris barang menggunakan Laravel 12, MySQL, dan Breeze.

## Fitur
- Login dan register (role Admin dan Staf)
- Kategori barang
- Data barang (stok, kondisi, lokasi)
- Barang masuk dan barang keluar (stok otomatis berubah)
- Laporan stok (filter, ekspor CSV, cetak PDF)
- Dashboard (stok menipis, barang rusak)
- Riwayat mutasi per barang

## Cara menjalankan
1. Clone repository dan masuk ke foldernya
2. `composer install`
3. `npm install`
4. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
5. Buat database `db_inventaris` di phpMyAdmin, lalu import `database-backup/db_inventaris.sql`
6. Jalankan `npm run dev` dan `php artisan serve`
7. Buka http://localhost:8000

## Akun demo
- Admin: admin@gmail.com
- Staf: staf@gmail.com
(password diberikan terpisah)