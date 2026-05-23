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

    public function addBook(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'required|unique:books',
        ]);

        Book::create($request->all());
        return redirect('/dashboard')->with('success', 'Buku berhasil ditambahkan');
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
        return redirect('/dashboard')->with('success', 'Anggota berhasil ditambahkan');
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
            'user_id' => $request->member_id, // Map member_id to user_id column
            'book_id' => $request->book_id,
            'borrowed_at' => $borrowedAt,
            'borrow_date' => $borrowedAt, // Keep legacy column
            'due_date' => $borrowedAt->copy()->addDays(Borrowing::LOAN_PERIOD_DAYS),
            'status' => 'borrowed',
            'fine_amount' => 0,
        ]);

        $book->update(['status' => 'borrowed']);
        return redirect('/dashboard')->with('success', 'Buku berhasil dipinjam');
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
        return redirect('/dashboard')->with('success', 'Buku berhasil dikembalikan');
    }
}
