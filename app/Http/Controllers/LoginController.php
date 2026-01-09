<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // ==========================================================
    // 1. FITUR LOGIN (JANGAN DIUBAH, SUDAH AMAN)
    // ==========================================================

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek Role & Redirect
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($role === 'santri') {
                return redirect()->route('santri.dashboard');
            }
            if ($role === 'pengunjung') {
                return redirect()->route('pengunjung.dashboard');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput();
    }

    // ==========================================================
    // 2. FITUR REGISTER (INI YANG SAYA SESUAIKAN DENGAN BLADE KAMU)
    // ==========================================================

    public function registerForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // 1. Validasi Input (Sesuai form blade kamu)
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:6|confirmed', // 'confirmed' akan otomatis cek field password_confirmation
            'role'      => 'required|in:admin,santri,pengunjung', // Pastikan role valid
        ]);

        // 2. Cek Logika Pembatasan Admin (Backend Security)
        // Meskipun di Blade sudah disable, kita cegah juga di sini biar aman dari hack
        if ($request->role == 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount >= 3) {
                return back()->withErrors(['role' => 'Kuota Admin sudah penuh!'])->withInput();
            }
        }

        // 3. Simpan User Baru
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role, // Simpan role sesuai pilihan user
        ]);

        // 4. Redirect ke Login
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan akun baru.');
    }

    // ==========================================================
    // 3. FITUR LOGOUT
    // ==========================================================

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('landing');
    }
}