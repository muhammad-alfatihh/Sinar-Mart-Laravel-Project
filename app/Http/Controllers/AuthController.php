<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pengguna = Pengguna::where('username', $credentials['username'])->first();

        if (! $pengguna || ! Hash::check($credentials['password'], $pengguna->password_hash)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password tidak valid.']);
        }

        if (! $pengguna->aktif) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun ini telah dinonaktifkan.']);
        }

        Auth::login($pengguna, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($pengguna);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil keluar dari sistem.');
    }

    protected function redirectByRole(Pengguna $user)
    {
        return match ($user->peran) {
            'pemilik' => redirect()->route('dashboard.pemilik'),
            'admin_gudang' => redirect()->route('dashboard.gudang'),
            'kasir' => redirect()->route('dashboard.kasir'),
            'pemasok' => redirect()->route('dashboard.pemasok'),
            default => redirect()->route('login'),
        };
    }
}
