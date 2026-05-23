<div align="center">
  <div style="max-width: 960px; margin: 0 auto; padding: 24px 16px 40px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; border-radius: 24px; padding: 56px 32px; box-shadow: 0 24px 60px rgba(102, 126, 234, 0.28);">
      <p style="margin: 0 0 12px; font-size: 0.95rem; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.92;">Sistem Perpustakaan Digital</p>
      <h1 style="margin: 0; font-size: 2.5rem; line-height: 1.15;">Kelola perpustakaan Anda dengan lebih efisien</h1>
      <p style="max-width: 720px; margin: 16px auto 0; font-size: 1.05rem; line-height: 1.7; opacity: 0.96;">
        Aplikasi manajemen perpustakaan berbasis Laravel untuk mengelola buku, anggota, peminjaman, dan dashboard admin serta member secara terintegrasi.
      </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 24px;">
      <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 24px; text-align: left; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <div style="font-size: 2rem; margin-bottom: 12px;">📚</div>
        <h3 style="margin: 0 0 8px; font-size: 1.05rem; color: #111827;">Manajemen Buku</h3>
        <p style="margin: 0; color: #4b5563; line-height: 1.6;">Tambah, lihat, dan kelola koleksi buku dengan cepat.</p>
      </div>
      <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 24px; text-align: left; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <div style="font-size: 2rem; margin-bottom: 12px;">👥</div>
        <h3 style="margin: 0 0 8px; font-size: 1.05rem; color: #111827;">Anggota & Riwayat</h3>
        <p style="margin: 0; color: #4b5563; line-height: 1.6;">Kelola anggota dan pantau riwayat peminjaman mereka.</p>
      </div>
      <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 24px; text-align: left; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <div style="font-size: 2rem; margin-bottom: 12px;">🔄</div>
        <h3 style="margin: 0 0 8px; font-size: 1.05rem; color: #111827;">Peminjaman & Pengembalian</h3>
        <p style="margin: 0; color: #4b5563; line-height: 1.6;">Proses peminjaman dan pengembalian dengan alur yang lebih efisien.</p>
      </div>
      <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 24px; text-align: left; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <div style="font-size: 2rem; margin-bottom: 12px;">📊</div>
        <h3 style="margin: 0 0 8px; font-size: 1.05rem; color: #111827;">Dashboard Statistik</h3>
        <p style="margin: 0; color: #4b5563; line-height: 1.6;">Lihat ringkasan aktivitas perpustakaan secara real-time.</p>
      </div>
    </div>

    <div style="margin-top: 28px; display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
      <a href="#fitur" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 999px; font-weight: 700;">Lihat Fitur</a>
      <a href="#instalasi" style="display: inline-block; background: #ffffff; color: #4338ca; border: 2px solid #c7d2fe; text-decoration: none; padding: 12px 22px; border-radius: 999px; font-weight: 700;">Cara Instalasi</a>
    </div>
  </div>
</div>

## ✨ Fitur Utama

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

## 🚀 Instalasi

1. Clone repository
2. Install dependencies: `composer install`
3. Copy `.env.example` ke `.env` dan konfigurasi database
4. Jalankan migrasi: `php artisan migrate`
5. Jalankan seeder: `php artisan db:seed`
6. Jalankan server: `php artisan serve`

## 🔐 Akun Default

- **Admin**: email `admin@example.com`, password `password`
- **Member**: email `member@example.com`, password `password`

## 🛠️ Teknologi

- Laravel 11
- PHP 8.1+
- SQLite (default)
- Tailwind CSS
- Blade Templates

## 🗂️ Struktur Database

- `users`: Tabel untuk admin
- `members`: Tabel untuk anggota
- `books`: Tabel untuk buku
- `borrowings`: Tabel untuk peminjaman

## 📍 Routes

- `GET /` - Redirect ke login
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /logout` - Logout
- `GET /admin` - Dashboard admin
- `GET /member` - Dashboard member

## 🔒 Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
