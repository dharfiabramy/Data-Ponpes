<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('galeri.index', compact('galeris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'            => 'required|string',
            'kategori'         => 'required|string',
            'tanggal_kegiatan' => 'required|date',
            'foto'             => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

$filename = null; // Inisialisasi awal agar tidak error
        
if ($request->hasFile('foto')) {
    $file = $request->file('foto');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('foto_galeri'), $filename);
}

Galeri::create([
    'judul'            => $request->judul,
    'kategori'         => $request->kategori,
    'deskripsi'        => $request->deskripsi,
    'tanggal_kegiatan' => $request->tanggal_kegiatan,
    'foto'             => $filename,
]);

        return back()->with('success', 'Dokumentasi Dayah berhasil disimpan');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        if ($galeri->foto && File::exists(public_path('foto_galeri/' . $galeri->foto))) {
            File::delete(public_path('foto_galeri/' . $galeri->foto));
        }
        $galeri->delete();
        return back()->with('success', 'Foto berhasil dihapus');
    }
}