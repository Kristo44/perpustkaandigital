@extends('layouts.landing')

@section('title', 'Landing Page Perpustakaan Digital')

@section('content')
    @include('components.landing.navbar', [
        'isAdminLoggedIn' => $isAdminLoggedIn,
        'isMemberLoggedIn' => $isMemberLoggedIn,
        'dashboardRoute' => $dashboardRoute,
    ])

    <section id="home" class="hero-section bg-light">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="hero-badge">Perpustakaan Digital Profesional</div>
                    <h1 class="hero-title fw-bold">Platform manajemen perpustakaan modern untuk admin dan member.</h1>
                    <p class="hero-text lead mt-4">Maksimalkan pengalaman koleksi buku, peminjaman, dan pengembalian dengan antarmuka yang bersih, responsif, dan mudah dinavigasi.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                        @if(!$isAdminLoggedIn && !$isMemberLoggedIn)
                            <a href="{{ route('login') }}" class="btn btn-cta btn-lg">Masuk Sekarang</a>
                            <a href="{{ route('register.member') }}" class="btn btn-outline-primary btn-lg btn-ghost">Daftar Member</a>
                        @else
                            <a href="{{ $dashboardRoute }}" class="btn btn-cta btn-lg">Masuk ke Dashboard</a>
                        @endif
                    </div>
                    <div class="row row-cols-1 row-cols-sm-3 g-3 mt-5">
                        <div class="col">
                            <div class="text-muted small">Sistem Terpercaya</div>
                            <div class="fw-bold">Proses yang Terjaga</div>
                        </div>
                        <div class="col">
                            <div class="text-muted small">User Friendly</div>
                            <div class="fw-bold">Navigasi Cepat</div>
                        </div>
                        <div class="col">
                            <div class="text-muted small">Terintegrasi</div>
                            <div class="fw-bold">Dashboard Otomatis</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual p-4">
                        <div class="card card-ghost border-0 mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <p class="text-muted mb-1">Koleksi terbaru</p>
                                        <h5 class="fw-bold mb-0">Buku populer</h5>
                                    </div>
                                    <div class="feature-icon"><i class="fa-solid fa-book-open"></i></div>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0 rounded-4 bg-primary bg-opacity-10 p-3">
                                        <i class="fa-solid fa-book text-primary fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Sistem Peminjaman</h6>
                                        <p class="text-muted small mb-0">Kelola pinjaman dengan mudah untuk member aktif.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card card-ghost border-0 p-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-7">
                                    <div class="text-muted small">Akses Cepat</div>
                                    <h5 class="fw-bold">Cari Buku dengan Mudah</h5>
                                </div>
                                <div class="col-5 text-end">
                                    <span class="feature-icon"><i class="fa-solid fa-search"></i></span>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="progress" style="height: 10px; border-radius: 999px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 85%;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="text-muted small mt-2 mb-0">85% pengguna merasa pencarian buku lebih cepat dan efektif.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <h2 class="fw-bold">Tentang Perpustakaan Kami</h2>
                    <p class="text-muted">Sistem ini dirancang untuk memberikan pengalaman perpustakaan modern dengan pencarian buku cepat, peminjaman online, dan manajemen anggota untuk admin serta member.</p>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="fa-solid fa-check text-primary me-2"></i>Antarmuka yang responsif dan mudah dipakai.</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-primary me-2"></i>Integrasi penuh dengan sistem login dan dashboard yang sudah ada.</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-primary me-2"></i>Didesain untuk menjaga fitur lama tetap utuh tanpa perubahan database.</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="card card-ghost border-0 shadow-sm p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="feature-icon"><i class="fa-solid fa-lightbulb"></i></div>
                            <div>
                                <h5 class="mb-1">Dirancang untuk Profesional</h5>
                                <p class="mb-0 text-muted">Tampilan bersih dan modern cocok untuk institusi pendidikan dan organisasi perpustakaan.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <h5 class="mb-1">Aman dan Andal</h5>
                                <p class="mb-0 text-muted">Menggunakan mekanisme autentikasi yang sudah tersedia dan aman.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge rounded-pill badge-soft">Fitur Unggulan</span>
                <h2 class="mt-3 fw-bold">Fitur yang mendukung perpustakaan digital</h2>
                <p class="text-muted mx-auto" style="max-width: 680px;">Platform ini memperkuat proses peminjaman dan pengelolaan buku tanpa mengganggu jalannya fitur yang sudah ada.</p>
            </div>
            <div class="row g-4">
                @foreach($features as $feature)
                    <div class="col-md-4">
                        @include('components.landing.feature-card', ['feature' => $feature])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="books" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Koleksi Buku Terbaru</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">Menampilkan buku terbaru dari perpustakaan. Semua data dipanggil langsung dari database tanpa mengubah struktur sistem.</p>
            </div>
            <div class="row g-4">
                @forelse($latestBooks as $book)
                    <div class="col-md-4">
                        @include('components.landing.book-card', ['book' => $book])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary text-center mb-0">Tidak ada buku terbaru untuk ditampilkan saat ini.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="workflow" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Cara Kerja</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">Langkah sederhana untuk mulai menggunakan perpustakaan digital Anda dan mengelola buku secara efisien.</p>
            </div>
            <div class="row g-4">
                @foreach($processSteps as $step)
                    <div class="col-md-4">
                        <div class="card h-100 card-ghost border-0 shadow-sm p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="step-icon me-3">{{ $step['step'] }}</div>
                                <h5 class="mb-0">{{ $step['title'] }}</h5>
                            </div>
                            <p class="text-muted mb-0">{{ $step['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold">Statistik Perpustakaan</h2>
                    <p class="text-muted">Ringkasan metrik utama yang menunjukkan performa dan cakupan layanan perpustakaan digital Anda.</p>
                    <div class="row g-3 mt-4">
                        @foreach($stats as $stat)
                            <div class="col-4">
                                <div class="text-center p-4 rounded-4 border card-ghost h-100">
                                    <div class="stat-icon mb-3"><i class="fa-solid {{ $stat['icon'] }}"></i></div>
                                    <h3 class="mb-1">{{ $stat['value'] }}</h3>
                                    <p class="text-muted mb-0">{{ $stat['label'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-ghost border-0 shadow-sm p-4">
                        <div class="p-4 bg-white rounded-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="testimonial-icon"><i class="fa-solid fa-star"></i></div>
                                <div>
                                    <h5 class="mb-0">Testimoni Anggota</h5>
                                    <p class="text-muted mb-0">Pendapat pengguna yang sudah merasakan manfaat layanan.</p>
                                </div>
                            </div>
                            @foreach($testimonials as $testimonial)
                                <div class="mb-4">
                                    <p class="fst-italic text-muted">“{{ $testimonial['quote'] }}”</p>
                                    <p class="mb-0"><strong>{{ $testimonial['name'] }}</strong> — <span class="text-muted">{{ $testimonial['role'] }}</span></p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">Jawaban singkat untuk membantu pengguna menemukan informasi penting dengan cepat.</p>
            </div>
            <div class="row gy-3">
                @foreach($faqs as $index => $faq)
                    <div class="col-lg-4">
                        @include('components.landing.faq-item', ['faq' => $faq, 'index' => $index])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="rounded-4 bg-primary text-white p-5 text-center shadow-sm">
                <h2 class="fw-bold">Siap memperkuat perpustakaan digital Anda?</h2>
                <p class="lead text-white-75">Gabung sekarang untuk memudahkan administrasi dan peminjaman buku dengan pengalaman berbasis web yang modern.</p>
                @if(!$isAdminLoggedIn && !$isMemberLoggedIn)
                    <a href="{{ route('register.member') }}" class="btn btn-light btn-lg px-5 mt-3">Daftar Sekarang</a>
                @else
                    <a href="{{ $dashboardRoute }}" class="btn btn-light btn-lg px-5 mt-3">Buka Dashboard</a>
                @endif
            </div>
        </div>
    </section>

    <footer class="footer-section py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-6">
                    <h5 class="text-white">Perpustakaan Digital</h5>
                    <p class="text-white-75">Sistem perpustakaan profesional yang mendukung admin dan member dalam satu platform yang mudah digunakan.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white">Navigasi</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Fitur</a></li>
                        <li><a href="#">Buku Terbaru</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white">Hubungi</h6>
                    <p class="text-white-75 mb-0">support@perpustakaandigital.id</p>
                </div>
            </div>
            <div class="border-top border-white-10 mt-4 pt-4 text-center text-white-50">
                &copy; 2026 Sistem Perpustakaan Digital. Semua hak dilindungi.
            </div>
        </div>
    </footer>
@endsection
