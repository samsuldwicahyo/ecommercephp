<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login.login');
    }

    public function login(Request $request)
{
    // 1. Validasi input
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $remember = $request->has('remember');

    // 2. Coba proses Login
    if (Auth::attempt($credentials, $remember)) {
    $request->session()->regenerate();

    // Debugging: Jika masih ke halaman user, aktifkan baris di bawah ini untuk cek manual
    // dd(Auth::user()->role, Auth::user()->isAdmin());

    if (Auth::user()->isAdmin()) {
        // Gunakan redirect()->route() secara langsung tanpa intended() untuk tes
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('account.index');
}

    // 4. Jika login gagal
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
