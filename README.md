# Perpustakaan Digital - Modul Katalog & Buku (Studi Kasus 01, Individu A)

Laravel 9 + Breeze (auth) + Bootstrap 5 (tampilan modul buku).

## Cara menjalankan
1. `composer install`
2. `cp .env.example .env` lalu `php artisan key:generate`
3. Buat database MySQL `perpustakaan_digital`, sesuaikan DB_USERNAME / DB_PASSWORD di `.env`
4. `php artisan migrate --seed`
5. `php artisan serve` lalu buka http://127.0.0.1:8000

Tidak perlu `npm install` (Tailwind & Alpine untuk halaman login dimuat lewat CDN).

## Fitur Minggu 6-7
- Model `Buku`, `BukuController` (CRUD + validasi), 2 view Blade (`buku/index`, `buku/form`) dengan layout `layouts/bootstrap`
- Login / Register / Logout (Laravel Breeze)
- Halaman `/buku` hanya bisa diakses setelah login

## Minggu 8-10: Role Access Control
- Kolom `role` di tabel `users` (`admin` / `member`, default `member`) lewat migration `add_role_to_users_table`
- Middleware `RoleMiddleware` (alias `role`) di `app/Http/Middleware`, didaftarkan di `Kernel.php`
- `member`: hanya boleh melihat daftar buku. `admin`: boleh tambah, edit, hapus
- Akses tanpa izin menampilkan halaman 403 (`resources/views/errors/403.blade.php`)
- Akun demo (dari seeder): `admin@perpus.test` / `admin12345` dan `member@perpus.test` / `member12345`
