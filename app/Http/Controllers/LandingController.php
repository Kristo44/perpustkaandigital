<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function show()
    {
        $latestBooks = Book::orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('landing', [
            'latestBooks' => $latestBooks,
            'isAdminLoggedIn' => auth()->guard('web')->check(),
            'isMemberLoggedIn' => auth()->guard('member')->check(),
            'dashboardRoute' => auth()->guard('web')->check()
                ? route('dashboard')
                : (auth()->guard('member')->check() ? route('member.dashboard') : route('login')),
            'features' => [
                [
                    'icon' => 'fa-book-open',
                    'title' => 'Koleksi Terlengkap',
                    'description' => 'Akses ribuan judul dari fiksi, non-fiksi, referensi, dan jurnal terbaru setiap saat.',
                ],
                [
                    'icon' => 'fa-user-graduate',
                    'title' => 'Manajemen Anggota',
                    'description' => 'Kelola data anggota dan riwayat peminjaman dalam satu dashboard yang mudah digunakan.',
                ],
                [
                    'icon' => 'fa-calendar-check',
                    'title' => 'Peminjaman Cepat',
                    'description' => 'Proses peminjaman dan pengembalian buku lebih cepat dengan sistem yang terintegrasi.',
                ],
            ],
            'processSteps' => [
                [
                    'step' => '1',
                    'title' => 'Masuk atau Daftar',
                    'description' => 'Akses sistem melalui akun admin atau member untuk memulai layanan perpustakaan.',
                ],
                [
                    'step' => '2',
                    'title' => 'Telusuri Koleksi',
                    'description' => 'Cari buku terbaru dan kategori favorit Anda dengan pencarian yang cepat.',
                ],
                [
                    'step' => '3',
                    'title' => 'Pinjam & Nikmati',
                    'description' => 'Pinjam buku, catat tenggat, dan kelola pengembalian dari dashboard Anda.',
                ],
            ],
            'stats' => [
                [
                    'icon' => 'fa-book',
                    'value' => Book::count(),
                    'label' => 'Buku Tersedia',
                ],
                [
                    'icon' => 'fa-users',
                    'value' => 128,
                    'label' => 'Anggota Aktif',
                ],
                [
                    'icon' => 'fa-clock',
                    'value' => 365,
                    'label' => 'Layanan 24/7',
                ],
            ],
            'testimonials' => [
                [
                    'quote' => 'Sistem ini membuat manajemen perpustakaan lebih rapi dan mudah diakses, terutama untuk koleksi digital kami.',
                    'name' => 'Dewi Prasetya',
                    'role' => 'Petugas Perpustakaan',
                ],
                [
                    'quote' => 'Saya bisa mencari buku, meminjam, dan melihat riwayat tanpa harus datang langsung ke perpustakaan.',
                    'name' => 'Rizky Ahmad',
                    'role' => 'Member Aktif',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Bagaimana cara mendaftar sebagai member?',
                    'answer' => 'Klik tombol Daftar, isi data lengkap, lalu login untuk mulai meminjam buku.',
                ],
                [
                    'question' => 'Apakah admin dapat mengelola buku dari landing page?',
                    'answer' => 'Admin harus login ke dashboard untuk menambah, mengubah, dan mengelola koleksi buku.',
                ],
                [
                    'question' => 'Bagaimana melihat buku terbaru?',
                    'answer' => 'Bagian Koleksi Buku Terbaru menampilkan buku paling baru yang ditambahkan ke sistem.',
                ],
            ],
        ]);
    }
}
