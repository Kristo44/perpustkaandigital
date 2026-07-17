<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,member',
        ]);

        $credentials = $request->only('email', 'password');

        if ($request->role === 'admin') {
            if (Auth::attempt($credentials)) {
                return redirect()->route('admin.dashboard');
            }
        } elseif ($request->role === 'member') {
            $member = Member::where('email', $request->email)->first();
            if ($member && Hash::check($request->password, $member->password)) {
                Auth::guard('member')->login($member);
                return redirect()->route('member.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
