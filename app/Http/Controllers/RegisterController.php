<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Tampilkan form register
     */
    public function showRegisterForm()
    {
        return view('register');
    }

    /**
     * Proses register
     */
    public function register(Request $request)
    {
        // 1. Validasi Input (Tambahkan validasi role)
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|string|in:admin,pengunjung', // Wajib pilih salah satu
        ]);

        // 2. Simpan ke Database (Tambahkan field role)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role, // <-- INI YANG BARU
        ]);

        // 3. Login otomatis setelah daftar
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }
}