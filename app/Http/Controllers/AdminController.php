<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;

class AdminController extends Controller
{
    public function dashboard()
    {
        $books = Book::all();
        $members = Member::with('borrowings')->get();
        $borrowings = Borrowing::with('book', 'member')->get();

        return view('dashboard', compact('books', 'members', 'borrowings'));
    }

    public function members()
    {
        $members = Member::with('borrowings.book')->get();
        return view('members', compact('members'));
    }

    public function catalog(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $books = Book::query();

        if ($search) {
            $books->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['available', 'borrowed'])) {
            $books->where('status', $status);
        }

        $books = $books->get();
        return view('catalog', compact('books', 'search', 'status'));
    }

    public function catalogChat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $reply = $this->getChatbotReply($request->message);

        return response()->json(['reply' => $reply]);
    }

    protected function getChatbotReply(string $message): string
    {
        $messageLower = trim(strtolower($message));

        if ($apiKey = env('OPENAI_API_KEY')) {
            $openAiReply = $this->queryOpenAi($message, $apiKey);
            if ($openAiReply) {
                return $openAiReply;
            }
        }

        return $this->generateRuleBasedReply($messageLower);
    }

    protected function queryOpenAi(string $message, string $apiKey): ?string
    {
        $payload = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => 'Kamu adalah asisten perpustakaan yang membantu pengguna dalam bahasa Indonesia. Jawab secara ringkas dan relevan.'],
                ['role' => 'user', 'content' => $message],
            ],
            'max_tokens' => 250,
            'temperature' => 0.7,
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer '.$apiKey,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error || !$response) {
            return null;
        }

        $result = json_decode($response, true);
        if (!is_array($result) || empty($result['choices'][0]['message']['content'])) {
            return null;
        }

        return trim($result['choices'][0]['message']['content']);
    }

    protected function generateRuleBasedReply(string $messageLower): string
    {
        if (preg_match('/\b(tersedia|dipinjam|ketersediaan|status)\b/', $messageLower)) {
            $total = Book::count();
            $available = Book::where('status', 'available')->count();
            $borrowed = Book::where('status', 'borrowed')->count();

            return "Total buku: {$total}. Tersedia: {$available}. Dipinjam: {$borrowed}.";
        }

        if (preg_match('/\b(isbn|judul|penulis|cari|temukan)\b/', $messageLower)) {
            $query = Book::query();

            if (preg_match('/isbn\s*[:\-]?\s*([0-9a-z\-]+)/i', $messageLower, $match)) {
                $query->where('isbn', 'like', "%{$match[1]}%");
            } elseif (preg_match('/penulis\s+(.+)/i', $messageLower, $match)) {
                $query->where('author', 'like', "%{$match[1]}%");
            } elseif (preg_match('/judul\s+(.+)/i', $messageLower, $match)) {
                $query->where('title', 'like', "%{$match[1]}%");
            } else {
                $searchText = trim(preg_replace('/\b(cari|buku|berdasarkan|yang|adalah|tentang)\b/', ' ', $messageLower));
                $query->where(function ($filter) use ($searchText) {
                    $filter->where('title', 'like', "%{$searchText}%")
                           ->orWhere('author', 'like', "%{$searchText}%")
                           ->orWhere('isbn', 'like', "%{$searchText}%");
                });
            }

            $books = $query->limit(5)->get();
            if ($books->isEmpty()) {
                return 'Maaf, saya tidak menemukan buku yang cocok dengan permintaan Anda.';
            }

            $lines = $books->map(function ($book) {
                return "{$book->title} oleh {$book->author} (ISBN: {$book->isbn}) - Status: " . ($book->status === 'available' ? 'Tersedia' : 'Dipinjam');
            })->toArray();

            return "Saya menemukan buku berikut:\n" . implode("\n", $lines);
        }

        if (preg_match('/\b(pinjam|kembalikan|denda|lama pinjam|peminjaman)\b/', $messageLower)) {
            return 'Untuk meminjam buku, gunakan formulir peminjaman di dashboard. Jika ingin mengembalikan buku, pilih transaksi yang sedang dipinjam. Denda akan dihitung otomatis setelah melewati tanggal jatuh tempo.';
        }

        if (preg_match('/\b(halo|hai|selamat|terima kasih|bye|terserah)\b/', $messageLower)) {
            return 'Halo! Saya adalah asisten perpustakaan digital. Silakan tanyakan tentang buku, ketersediaan, atau peminjaman.';
        }

        return 'Saya siap membantu. Coba tanyakan tentang buku atau status ketersediaan, misalnya "Cari buku tentang teknologi" atau "Berapa banyak buku tersedia?".';
    }

    public function addBook(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'required|unique:books',
        ]);

        Book::create($request->all());
        return redirect()->route('dashboard')->with('success', 'Buku berhasil ditambahkan');
    }

    public function addMember(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members',
            'phone' => 'required',
            'password' => 'required|min:6',
        ]);

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('dashboard')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function borrowBook(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::find($request->book_id);
        if ($book->status == 'borrowed') {
            return back()->withErrors(['book_id' => 'Buku sudah dipinjam']);
        }

        $borrowedAt = now();
        Borrowing::create([
            'user_id' => $request->member_id,
            'book_id' => $request->book_id,
            'borrowed_at' => $borrowedAt,
            'borrow_date' => $borrowedAt,
            'due_date' => $borrowedAt->copy()->addDays(Borrowing::LOAN_PERIOD_DAYS),
            'status' => 'borrowed',
            'fine_amount' => 0,
        ]);

        $book->update(['status' => 'borrowed']);
        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam');
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
        ]);

        $borrowing = Borrowing::find($request->borrowing_id);
        $dueDate = $borrowing->due_date ?? $borrowing->borrowed_at->copy()->addDays(Borrowing::LOAN_PERIOD_DAYS);
        $fineAmount = Borrowing::calculateFine($dueDate, now());

        $borrowing->update([
            'returned_at' => now(),
            'status' => 'returned',
            'fine_amount' => $fineAmount,
        ]);

        $borrowing->book->update(['status' => 'available']);
        return redirect()->route('dashboard')->with('success', 'Buku berhasil dikembalikan');
    }
}
