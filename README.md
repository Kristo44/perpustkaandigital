# Sistem Perpustakaan Digital

Proyek Laravel untuk manajemen perpustakaan digital yang lengkap dengan fitur CRUD untuk buku, anggota, dan peminjaman.

## Fitur

- **Autentikasi**: Login untuk Admin dan Member
- **Dashboard Admin**:
  - Kelola buku (tambah, lihat)
  - Kelola anggota (tambah, lihat)
  - Pinjam buku
  - Kembalikan buku
  - Lihat statistik
- **Dashboard Member**:
  - Lihat riwayat peminjaman
  - Lihat status buku yang dipinjam

## Instalasi

1. Clone repository
2. Install dependencies: `composer install`
3. Copy `.env.example` ke `.env` dan konfigurasi database
4. Jalankan migrasi: `php artisan migrate`
5. Jalankan seeder: `php artisan db:seed`
6. Jalankan server: `php artisan serve`

## Akun Default

- **Admin**: email `admin@example.com`, password `password`
- **Member**: email `member@example.com`, password `password`

## Teknologi

- Laravel 11
- PHP 8.1+
- SQLite (default)
- Tailwind CSS
- Blade Templates

## Struktur Database

- `users`: Tabel untuk admin
- `members`: Tabel untuk anggota
- `books`: Tabel untuk buku
- `borrowings`: Tabel untuk peminjaman

## Routes

- `GET /` - Redirect ke login
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /logout` - Logout
- `GET /admin` - Dashboard admin
- `GET /member` - Dashboard member

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
