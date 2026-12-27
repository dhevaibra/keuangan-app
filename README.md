# Keuangan App

Aplikasi web manajemen keuangan sederhana untuk mencatat pemasukan dan pengeluaran.
Menggunakan techstack
Laravel 12, PHP 8.2, MySQL, Blade, Bootstrap 5, Chart.js

## Fitur

- Login dan logout
- Role Admin, Finance, dan Viewer
- Dashboard dengan ringkasan dan grafik
- CRUD kategori dan transaksi
- Pencarian, filter, dan pagination
- Kelola pengguna (khusus Admin)

Belum tersedia: laporan keuangan per periode.

## Cara menjalankan

1. `git clone https://github.com/dhevaibra/keuangan-app`
2. `cd keuangan-app`
3. `composer install`
4. Salin `.env.example` menjadi `.env`
5. `php artisan key:generate`
6. Buat database MySQL `keuangan_app`, lalu atur `DB_*` di `.env`
7. `php artisan migrate --seed`
8. `php artisan serve`

## Akun demo

| Role    | Email               | Password  |
| ------- | ------------------- | --------- |
| Admin   | dheva@gmail.com     | dheva123  |
| Admin   | nataya@gmail.com    | nataya123 |
| Finance | finance@example.com | password  |
| Viewer  | viewer@example.com  | password  |

## Hak akses

| Fitur                         | Admin | Finance | Viewer |
| ----------------------------- | ----- | ------- | ------ |
| Dashboard dan lihat transaksi | Ya    | Ya      | Ya     |
| Kelola transaksi dan kategori | Ya    | Ya      | Tidak  |
| Kelola pengguna               | Ya    | Tidak   | Tidak  |
