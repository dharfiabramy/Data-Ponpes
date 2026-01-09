<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\Guru;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // ==========================================
    // 1. DASHBOARD ADMIN (Statistik Lengkap)
    // ==========================================
    public function adminIndex()
    {
        // Data statistik ini hanya untuk Admin
        $jumlahLaki = Santri::where('jenis_kelamin', 'L')->count();
        $jumlahPerempuan = Santri::where('jenis_kelamin', 'P')->count();
        $jumlahSantri = Santri::count();
        $jumlahGuru = Guru::count();

        // Arahkan ke file: resources/views/dashboard/admin.blade.php
        return view('dashboard.admin', compact('jumlahLaki', 'jumlahPerempuan', 'jumlahSantri', 'jumlahGuru'));
    }

    // ==========================================
    // 2. DASHBOARD SANTRI (Data Pribadi)
    // ==========================================
    public function santriIndex()
    {
        // Ambil data user yang sedang login
        $user = Auth::user(); 
        
        // Nanti kamu bisa tambah logic ambil nilai/jadwal santri di sini
        // $jadwal = Jadwal::where('kelas_id', $user->kelas_id)->get();

        // Arahkan ke file: resources/views/dashboard/santri.blade.php
        return view('dashboard.santri', compact('user'));
    }

    // ==========================================
    // 3. DASHBOARD PENGUNJUNG (Info Umum)
    // ==========================================
    public function pengunjungIndex()
    {
        // Pengunjung mungkin cuma butuh info berita terbaru
        // $berita = Berita::latest()->take(5)->get();

        // Arahkan ke file: resources/views/dashboard/pengunjung.blade.php
        return view('dashboard.pengunjung');
    }
}