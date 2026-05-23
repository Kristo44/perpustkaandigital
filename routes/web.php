<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect awal ke dashboard utama jika login, atau login jika tidak
Route::get('/', function () {
    if (Auth::guard('web')->check()) {
        return redirect('/dashboard');
    }
    if (Auth::guard('member')->check()) {
        return redirect()->route('member.dashboard');
    }
    return redirect('/login');
});

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/register-member', [AuthController::class, 'showMemberRegister'])->name('register.member');
Route::post('/register-member', [AuthController::class, 'processMemberRegister'])->name('register.member.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================
// MAIN APPLICATION ROUTES
// ======================

// Dashboard utama
Route::middleware('auth:web')->get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

// Halaman Anggota
Route::middleware('auth:web')->get('/members', [AdminController::class, 'members'])->name('members');

// Member dashboard
Route::middleware('auth:member')->get('/member/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');

// CRUD operations
Route::middleware('auth:web')->post('/add-book', [AdminController::class, 'addBook'])->name('addBook');
Route::middleware('auth:web')->post('/add-member', [AdminController::class, 'addMember'])->name('addMember');
Route::middleware('auth:web')->post('/borrow-book', [AdminController::class, 'borrowBook'])->name('borrowBook');
Route::middleware('auth:web')->post('/return-book', [AdminController::class, 'returnBook'])->name('returnBook');