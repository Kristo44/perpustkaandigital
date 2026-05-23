<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - Sistem Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Member Panel</h1>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 px-4 py-2 rounded">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Selamat Datang, {{ $member->name }}!</h2>
                    <p class="text-gray-600">Dashboard anggota untuk melihat profil dan riwayat pinjaman Anda.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">Logout</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
            <div class="lg:col-span-4 bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-semibold mb-4">Profil Anggota</h3>
                <div class="space-y-3 text-gray-700">
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium">{{ $member->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium">{{ $member->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nomor Telepon</p>
                        <p class="font-medium">{{ $member->phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Bergabung sejak</p>
                        <p class="font-medium">{{ $member->created_at->format('d F Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Buku Sedang Dipinjam</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $activeBorrowings->count() }}</p>
                <p class="text-sm text-gray-500">{{ $overdueBorrowings->count() }} terlambat</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Buku Dikembalikan</h3>
                <p class="text-2xl font-bold text-green-600">{{ $returnedBorrowings->count() }}</p>
                <p class="text-sm text-gray-500">Total riwayat selesai</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Peminjaman</h3>
                <p class="text-2xl font-bold text-purple-600">{{ $borrowings->count() }}</p>
                <p class="text-sm text-gray-500">Semua pinjaman</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Denda</h3>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalFine, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500">Denda saat ini</p>
            </div>
        </div>
    </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">Riwayat Peminjaman</h3>
            @if($borrowings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="px-4 py-2">Buku</th>
                            <th class="px-4 py-2">Tanggal Pinjam</th>
                            <th class="px-4 py-2">Jatuh Tempo</th>
                            <th class="px-4 py-2">Tanggal Kembali</th>
                            <th class="px-4 py-2">Denda</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $borrowing->book->title }}</td>
                                <td class="px-4 py-2">{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">{{ $borrowing->due_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    @if($borrowing->returned_at)
                                        {{ $borrowing->returned_at->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-red-600 font-semibold">{{ $borrowing->fine_formatted }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded text-sm {{ $borrowing->status == 'borrowed' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $borrowing->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                    <p class="text-gray-500">Belum ada riwayat peminjaman.</p>
                @endif
            </div>
        </div>
    </body>
