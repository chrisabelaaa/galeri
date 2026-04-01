<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        // Tampilkan halaman form login.
        return view('auth.login');
    }

    public function showRegister(): View
    {
        // Tampilkan halaman form daftar akun.
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        // Pastikan input login basic-nya valid dulu.
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // User bisa login pakai email atau username.
        $user = User::query()
            ->where('email', $validated['login'])
            ->orWhere('username', $validated['login'])
            ->first();

        // Kalau akun tidak ketemu atau password salah, balikin ke form dengan pesan error.
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Username/email atau password tidak valid.']);
        }

        // Login user lalu refresh session untuk keamanan.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('galeri.index')->with('status', 'Login berhasil.');
    }

    public function register(Request $request): RedirectResponse
    {
        // Validasi data register supaya formatnya rapi dan unik.
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Simpan akun baru ke database.
        $user = User::create([
            'username' => $validated['username'],
            'name' => $validated['nama_lengkap'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'alamat' => $validated['alamat'] ?? null,
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Setelah daftar berhasil, langsung login otomatis.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('galeri.index')->with('status', 'Registrasi berhasil.');
    }

    public function logout(Request $request): RedirectResponse
    {
        // Keluar dari akun dan bersihkan session biar aman.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Logout berhasil.');
    }
}
