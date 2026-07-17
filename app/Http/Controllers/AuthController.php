<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,member',
        ]);

        $credentials = $request->only('email', 'password');

        if ($request->role === 'admin') {
            $credentials['role'] = 'admin';
            if (Auth::guard('web')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'));
            }
        } elseif ($request->role === 'member') {
            if (Auth::guard('member')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('member.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showMemberRegister()
    {
        return view('register-member');
    }

    public function processMemberRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Akun member berhasil dibuat. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}