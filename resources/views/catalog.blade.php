<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Buku - Sistem Perpustakaan Digital</title>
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
        .book-animation {
            width: 128px;
            height: 128px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 32px;
            background: radial-gradient(circle at top left, rgba(102,122,255,0.18), transparent 50%), linear-gradient(180deg, #eff6ff 0%, #eef2ff 100%);
            box-shadow: 0 25px 45px rgba(102, 126, 234, 0.12);
        }
        .book-animation svg {
            width: 84px;
            height: 84px;
            animation: float-book 3.5s ease-in-out infinite;
        }
        .book-cover {
            transform-origin: left center;
            animation: cover-rotate 3.5s ease-in-out infinite;
        }
        .book-thumbnail {
            width: 48px;
            height: 64px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #9f7aea 100%);
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.18);
        }
        .book-thumbnail svg {
            width: 28px;
            height: 28px;
            margin-right: 6px;
        }
        .book-title-row {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }
        @keyframes float-book {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @keyframes cover-rotate {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(8deg); }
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
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('members') }}" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-users mr-2"></i>Anggota
                    </a>
                    <a href="#chatbot-section" class="hover:text-blue-200 transition-colors">
                        <i class="fas fa-robot mr-2"></i>AI Chatbot
                    </a>
                    <span class="text-sm">Katalog Buku</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-200 transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="book-animation">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="12" y="12" width="40" height="40" rx="8" fill="#ffffff" stroke="#667eea" stroke-width="2"/>
                            <path class="book-cover" d="M16 16 H44 V44 H18 C15.7909 44 14 42.2091 14 40 V18 C14 15.7909 15.7909 14 18 14 Z" fill="#c3dafe"/>
                            <path d="M18 18 H38 V36 H18 V18 Z" fill="#ffffff" opacity="0.9"/>
                            <path d="M22 24 H34" stroke="#667eea" stroke-width="2" stroke-linecap="round"/>
                            <path d="M22 30 H30" stroke="#667eea" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">Katalog Buku</h2>
                        <p class="text-gray-600 mt-2">Lihat semua buku yang tersimpan di sistem perpustakaan dan status ketersediaannya.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full md:w-auto">
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">Total Buku</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $books->count() }}</p>
                    </div>
                    <div class="bg-green-50 border border-green-100 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">Tersedia</p>
                        <p class="text-3xl font-bold text-green-600">{{ $books->where('status', 'available')->count() }}</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">Dipinjam</p>
                        <p class="text-3xl font-bold text-red-600">{{ $books->where('status', 'borrowed')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <form action="{{ route('catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Cari judul, penulis, atau ISBN" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    <select name="status" class="w-full sm:w-56 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Semua status</option>
                        <option value="available" {{ (isset($status) && $status === 'available') ? 'selected' : '' }}>Tersedia</option>
                        <option value="borrowed" {{ (isset($status) && $status === 'borrowed') ? 'selected' : '' }}>Dipinjam</option>
                    </select>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl btn-primary text-white font-semibold">Cari</button>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sampul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ISBN</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($books as $book)
                        @php
                            $initials = collect(explode(' ', $book->title))
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->filter()
                                ->take(2)
                                ->implode('');
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="book-title-row">
                                    <div class="book-thumbnail">
                                        {{ $initials ?: 'BK' }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $book->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->author }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->isbn }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $book->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <i class="fas {{ $book->status == 'available' ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                    {{ $book->status == 'available' ? 'Tersedia' : 'Dipinjam' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada buku yang terdaftar di katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="chatbot-section" class="bg-white p-6 rounded-xl shadow-lg mt-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">AI Chatbot Perpustakaan</h2>
                    <p class="text-gray-600 mt-1">Tanyakan tentang katalog buku, ketersediaan, atau aturan peminjaman.</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold">
                    AI Assistant
                </span>
            </div>

            <div id="chat-container" class="h-96 overflow-y-auto border border-gray-200 rounded-2xl p-4 space-y-4 bg-gray-50">
                <div class="chat-message bg-white shadow-sm rounded-2xl p-4 max-w-3xl">
                    <p class="text-gray-700">Halo! Tanyakan tentang buku atau ketersediaan di katalog. Contoh: "Cari buku tentang sejarah" atau "Berapa banyak buku tersedia?".</p>
                </div>
            </div>

            <form id="chat-form" class="mt-4 grid grid-cols-1 md:grid-cols-[1fr_auto] gap-3">
                <input id="chat-input" type="text" placeholder="Ketik pesan Anda..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold">Kirim</button>
            </form>
        </div>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const chatContainer = document.getElementById('chat-container');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function addChatBubble(message, isUser = false) {
            const bubble = document.createElement('div');
            bubble.className = `chat-message rounded-2xl p-4 max-w-3xl ${isUser ? 'bg-blue-600 text-white self-end ml-auto' : 'bg-white text-gray-800'}`;
            bubble.innerText = message;
            chatContainer.appendChild(bubble);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        chatForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const message = chatInput.value.trim();
            if (!message) {
                return;
            }

            addChatBubble(message, true);
            chatInput.value = '';

            try {
                const response = await fetch("{{ route('catalog.chat') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();
                if (data.reply) {
                    addChatBubble(data.reply, false);
                } else {
                    addChatBubble('Terjadi kesalahan, silakan coba lagi.', false);
                }
            } catch (error) {
                addChatBubble('Tidak dapat terhubung ke server. Periksa koneksi Anda.', false);
            }
        });
    </script>
</body>
</html>
