<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .hero-container {
            max-width: 900px;
            width: 100%;
        }
        .hero-content {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .hero-header {
            padding: 60px 40px;
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .hero-header h1 {
            font-size: 40px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .hero-header p {
            font-size: 16px;
            opacity: 0.95;
            margin-bottom: 10px;
        }
        .hero-body {
            padding: 50px 40px;
            text-align: center;
        }
        .hero-body h2 {
            font-size: 24px;
            color: #1b1b18;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .hero-body p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .feature-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
        }
        .feature-card .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .feature-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1b1b18;
            margin-bottom: 8px;
        }
        .feature-card p {
            font-size: 13px;
            color: #999;
            margin: 0;
        }
        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        .btn-secondary:hover {
            background: #f8f9fa;
        }
        .hero-footer {
            padding: 20px 40px;
            background: #f8f9fa;
            text-align: center;
            color: #666;
            font-size: 13px;
            border-top: 1px solid #e0e0e0;
        }
        .hero-footer p {
            margin: 0;
        }
        @media (max-width: 768px) {
            .hero-header {
                padding: 40px 30px;
            }
            .hero-header h1 {
                font-size: 28px;
            }
            .hero-body {
                padding: 30px 20px;
            }
            .features {
                grid-template-columns: 1fr;
            }
            .cta-buttons {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-header">
                <h1>?? Sistem Perpustakaan Digital</h1>
                <p>Kelola koleksi buku dan peminjaman dengan mudah</p>
            </div>

            <div class="hero-body">
                <h2>Selamat Datang</h2>
                <p>Sistem manajemen perpustakaan terintegrasi untuk memudahkan pengelolaan koleksi buku dan proses peminjaman serta pengembalian buku oleh anggota.</p>

                <div class="features">
                    <div class="feature-card">
                        <div class="icon">??</div>
                        <h3>Manajemen Buku</h3>
                        <p>Kelola koleksi buku dengan mudah dan terorganisir</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">??</div>
                        <h3>Anggota</h3>
                        <p>Kelola data anggota dan riwayat peminjaman mereka</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">??</div>
                        <h3>Peminjaman</h3>
                        <p>Proses peminjaman dan pengembalian yang efisien</p>
                    </div>
                    <div class="feature-card">
                        <div class="icon">??</div>
                        <h3>Laporan</h3>
                        <p>Laporan lengkap tentang aktivitas perpustakaan</p>
                    </div>
                </div>

                <div class="cta-buttons">
                    <a href="/login" class="btn btn-primary">Masuk ke Sistem</a>
                    <a href="#info" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
                </div>
            </div>

            <div class="hero-footer">
                <p>� 2026 Sistem Perpustakaan Digital � Kelola perpustakaan Anda dengan lebih efisien</p>
            </div>
        </div>
    </div>
</body>
</html>
