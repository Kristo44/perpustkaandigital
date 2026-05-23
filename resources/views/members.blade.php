<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Sistem Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .member-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <nav class="gradient-bg text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-book text-2xl"></i>
                    <h1 class="text-2xl font-bold">Sistem Perpustakaan Digital</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <span class="text-sm">Selamat datang, {{ Auth::guard('web')->user()?->name ?? 'Admin' }}</span>
                    <i class="fas fa-user-circle text-xl"></i>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-users text-green-600 text-3xl mr-4"></i>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Daftar Anggota Perpustakaan</h2>
                        <p class="text-gray-600">Kelola dan pantau semua anggota perpustakaan</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-green-600">{{ $members->count() }}</p>
                    <p class="text-sm text-gray-500">Total Anggota</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Anggota Aktif</p>
                        <p class="text-3xl font-bold text-green-600">{{ $members->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-user-check text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Peminjaman</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $members->sum(function($member) { return $member->borrowings->count(); }) }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-book-reader text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Buku Dipinjam Saat Ini</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $members->sum(function($member) { return $member->borrowings->where('status', 'borrowed')->count(); }) }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-hand-holding text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($members as $member)
                <div class="bg-white p-6 rounded-xl shadow-lg member-card transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <div class="bg-gradient-to-r from-green-400 to-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $member->name }}</h3>
                            <p class="text-sm text-gray-500">ID: {{ $member->id }}</p>
                        </div>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-envelope text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-600">{{ $member->email }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-phone text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-600">{{ $member->phone }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-calendar text-gray-400 mr-3 w-4"></i>
                            <span class="text-gray-600">Bergabung: {{ $member->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-2xl font-bold text-blue-600">{{ $member->borrowings->count() }}</p>
                                <p class="text-xs text-gray-500">Total Pinjam</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-green-600">{{ $member->borrowings->where('status', 'returned')->count() }}</p>
                                <p class="text-xs text-gray-500">Dikembalikan</p>
                            </div>
                        </div>
                    </div>

                    @if($member->borrowings->where('status', 'borrowed')->count() > 0)
                        <div class="mt-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex items-center text-sm text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <span>{{ $member->borrowings->where('status', 'borrowed')->count() }} buku sedang dipinjam</span>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if($members->isEmpty())
            <div class="bg-white p-12 rounded-xl shadow-lg text-center">
                <i class="fas fa-users text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada anggota</h3>
                <p class="text-gray-500">Tambahkan anggota pertama melalui dashboard.</p>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center mt-4 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                    <i class="fas fa-plus mr-2"></i>Kembali ke Dashboard
                </a>
            </div>
        @endif
    </div>
</body>
</html>