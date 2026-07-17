<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan Digital</title>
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
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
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
                    <a href="{{ route('members') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-users mr-2"></i>Anggota
                    </a>
                    <a href="{{ route('catalog') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-th-large mr-2"></i>Katalog Buku
                    </a>
                    @php $currentUser = Auth::guard('web')->user() ?? Auth::guard('member')->user(); @endphp
                    <span class="text-sm">Selamat datang, {{ $currentUser?->name ?? 'User' }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-200 transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                    <i class="fas fa-user-circle text-xl"></i>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Buku</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $books->count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-book text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Anggota</p>
                        <p class="text-3xl font-bold text-green-600">{{ $members->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Peminjaman Aktif</p>
                        <p class="text-3xl font-bold text-red-600">{{ $borrowings->where('status', 'borrowed')->count() }}</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-hand-holding text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg card-hover transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Buku Dikembalikan</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $borrowings->where('status', 'returned')->count() }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-undo text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Member Quick Details -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Detail Anggota Terbaru</h3>
                    <p class="text-gray-600">Lihat profil dan aktivitas peminjaman setiap member tanpa pindah halaman.</p>
                </div>
                <a href="{{ route('members') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Lihat semua anggota</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pinjaman</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktif</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($members->sortByDesc('created_at')->take(6) as $member)
                            @php
                                $activeLoans = $member->borrowings->where('status', 'borrowed')->count();
                                $totalLoans = $member->borrowings->count();
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $member->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->phone }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $totalLoans }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">{{ $activeLoans }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $activeLoans > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $activeLoans > 0 ? 'Pinjam aktif' : 'Tidak pinjam' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Forms Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Add Book Form -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center mb-6">
                    <i class="fas fa-plus-circle text-blue-600 text-xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-gray-800">Tambah Buku Baru</h3>
                </div>
                <form action="{{ route('addBook') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-heading mr-2"></i>Judul Buku
                        </label>
                        <input type="text" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan judul buku" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Penulis
                        </label>
                        <input type="text" name="author" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan nama penulis" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-hashtag mr-2"></i>ISBN
                        </label>
                        <input type="text" name="isbn" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan ISBN" required>
                    </div>
                    <button type="submit" class="w-full btn-primary text-white py-3 px-6 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                        <i class="fas fa-save mr-2"></i>Tambah Buku
                    </button>
                </form>
            </div>

            <!-- Add Member Form -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center mb-6">
                    <i class="fas fa-user-plus text-green-600 text-xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-gray-800">Tambah Anggota Baru</h3>
                </div>
                <form action="{{ route('addMember') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </label>
                        <input type="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" placeholder="Masukkan alamat email" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2"></i>Nomor Telepon
                        </label>
                        <input type="text" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" placeholder="Masukkan nomor telepon" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>Password
                        </label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" placeholder="Masukkan password anggota" required>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-lg font-medium hover:from-green-600 hover:to-green-700 hover:shadow-lg transition-all duration-300">
                        <i class="fas fa-save mr-2"></i>Tambah Anggota
                    </button>
                </form>
            </div>
        </div>

        <!-- Borrow Book Form -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex items-center mb-6">
                <i class="fas fa-hand-holding text-purple-600 text-xl mr-3"></i>
                <h3 class="text-xl font-semibold text-gray-800">Pinjam Buku</h3>
            </div>
            <form action="{{ route('borrowBook') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Pilih Anggota
                    </label>
                    <select name="member_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" required>
                        <option value="">Pilih Anggota</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-book mr-2"></i>Pilih Buku
                    </label>
                    <select name="book_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" required>
                        <option value="">Pilih Buku Tersedia</option>
                        @foreach($books->where('status', 'available') as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} - {{ $book->author }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-lg font-medium hover:from-purple-600 hover:to-purple-700 hover:shadow-lg transition-all duration-300">
                        <i class="fas fa-paper-plane mr-2"></i>Pinjam Buku
                    </button>
                </div>
            </form>
        </div>

        <!-- Return Book Form -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex items-center mb-6">
                <i class="fas fa-undo text-red-600 text-xl mr-3"></i>
                <h3 class="text-xl font-semibold text-gray-800">Kembalikan Buku</h3>
            </div>
            <form action="{{ route('returnBook') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-list mr-2"></i>Pilih Peminjaman
                    </label>
                    <select name="borrowing_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all" required>
                        <option value="">Pilih Peminjaman Aktif</option>
                        @foreach($borrowings->where('status', 'borrowed') as $borrowing)
                            <option value="{{ $borrowing->id }}">{{ $borrowing->book->title }} - {{ $borrowing->member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-3 px-6 rounded-lg font-medium hover:from-red-600 hover:to-red-700 hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-undo mr-2"></i>Kembalikan Buku
                </button>
            </form>
        </div>

        <!-- Active Borrowings & Overdue Fines -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex items-center mb-6">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mr-3"></i>
                <h3 class="text-xl font-semibold text-gray-800">Peminjaman Aktif & Denda Terlambat</h3>
            </div>
            @if($borrowings->where('status', 'borrowed')->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Anggota</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denda Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($borrowings->where('status', 'borrowed') as $borrowing)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $borrowing->book->title }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $borrowing->member->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $borrowing->due_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-red-600 font-semibold">{{ $borrowing->fine_formatted }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">Tidak ada peminjaman aktif saat ini.</p>
            @endif
        </div>

        <!-- Books Table -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <i class="fas fa-table text-blue-600 text-xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-gray-800">Daftar Buku</h3>
                </div>
                <span class="text-sm text-gray-500">{{ $books->count() }} buku total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ISBN</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($books as $book)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $book->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->author }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->isbn }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $book->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        <i class="fas {{ $book->status == 'available' ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                        {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
