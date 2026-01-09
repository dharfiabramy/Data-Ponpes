<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\Guru;

class BerandaController extends Controller
{
    public function pengunjung()
    {
        return view('beranda.pengunjung');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('beranda.admin');
        } elseif ($user->role === 'pengurus') {
            return view('beranda.pengurus');
        }

        // kalau tidak login / role lain diarahkan ke pengunjung
        return redirect()->route('beranda.pengunjung');
    }
}
