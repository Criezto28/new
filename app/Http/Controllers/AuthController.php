<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AuthController extends Controller
{
    function index()
    {
        return view('auth.login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (FacadesAuth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $user = FacadesAuth::user();

            ActivityLog::record('Login', 'User ' . $user->name . ' berhasil login.');

            if ($user->role === 'admin') {
                return redirect()->intended('/admin');
            } elseif ($user->role === 'petugas') {
                return redirect()->intended('/petugas');
            } elseif ($user->role === 'peminjam') {
                return redirect()->intended('/peminjam');
            } else {
                FacadesAuth::logout();
                return redirect()->back()->with('gagal', 'Role tidak dikenali.');
            }
        }

        return redirect()->back()->with('gagal', 'Email atau password salah.');
    }

    function logout(Request $request)
    {
        if (FacadesAuth::check()) {
            ActivityLog ::record('Logout', 'User ' . FacadesAuth::user()->name . ' berhasil logout.');
        }
        FacadesAuth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}