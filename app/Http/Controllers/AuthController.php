<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        // Jika sudah login, arahkan sesuai role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        // Validasi input login
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Memeriksa username dan password
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        $user = Auth::user();

        // Memastikan role pengguna dikenali
        if (!in_array($user->role, ['admin', 'customer', 'petugas', 'petugas_pelanggan'])) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'username' => 'Role akun belum memiliki hak akses.'
                ]);
        }

        // Arahkan pengguna sesuai role
        return $this->redirectByRole($user->role)
            ->with(
                'success',
                'Selamat datang, ' . $user->username . '!'
            );
    }

    /**
     * Mengarahkan pengguna berdasarkan role.
     */
    private function redirectByRole($role)
    {
        switch ($role) {

            case 'admin':
                // Admin masuk ke dashboard
                return redirect()->route('dashboard');

            case 'customer':
                // Customer masuk ke halaman layanan
                return redirect()->route('home');

            case 'petugas':
                // Petugas masuk ke halaman inventaris
                return redirect()->route('inventaris.index');
            
            case 'petugas_pelanggan':
                //Petugas pelanggan masuk ke halaman biodata pelanggan     
                return redirect()->route('biodata.daftar');
            default:
            
                // Role tidak dikenali
                Auth::logout();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'username' => 'Role akun tidak dikenali.'
                    ]);
        }
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session pengguna
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}

