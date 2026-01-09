<?php

namespace App\Http\Controllers;

use App\Models\Pimpinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PimpinanController extends Controller
{
    public function index()
    {
        $pimpinans = Pimpinan::all();
        return view('pimpinan.index', compact('pimpinans'));
    }

    public function create()
    {
        return view('pimpinan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'           => 'required|numeric',
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required|date',
            'jabatan'       => 'required',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $filename = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_pimpinan'), $filename);
        }

        Pimpinan::create([
            'nik'                 => $request->nik,
            'nama_lengkap'        => $request->nama_lengkap,
            'gelar_depan'         => $request->gelar_depan,
            'gelar_belakang'      => $request->gelar_belakang,
            'jenis_kelamin'       => $request->jenis_kelamin,
            'tempat_lahir'        => $request->tempat_lahir,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'no_hp'               => $request->no_hp,
            'jabatan'             => $request->jabatan,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'alamat_lengkap'      => $request->alamat_lengkap,
            'foto'                => $filename,
        ]);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data Berhasil Disimpan');
    }

    public function edit($id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        return view('pimpinan.edit', compact('pimpinan'));
    }

    public function update(Request $request, $id)
    {
        $pimpinan = Pimpinan::findOrFail($id);

        $request->validate([
            'nik'           => 'required|numeric',
            'nama_lengkap'  => 'required|string|max:255',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Siapkan data yang mau diupdate (selain foto)
        $dataToUpdate = [
            'nik'                 => $request->nik,
            'nama_lengkap'        => $request->nama_lengkap,
            'gelar_depan'         => $request->gelar_depan,
            'gelar_belakang'      => $request->gelar_belakang,
            'jenis_kelamin'       => $request->jenis_kelamin,
            'tempat_lahir'        => $request->tempat_lahir,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'no_hp'               => $request->no_hp,
            'jabatan'             => $request->jabatan,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'alamat_lengkap'      => $request->alamat_lengkap,
        ];

        // Cek apakah ada upload foto baru?
        if ($request->hasFile('foto')) {
            // 1. Hapus foto lama jika ada
            if ($pimpinan->foto && File::exists(public_path('foto_pimpinan/' . $pimpinan->foto))) {
                File::delete(public_path('foto_pimpinan/' . $pimpinan->foto));
            }
            
            // 2. Upload foto baru
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_pimpinan'), $filename);
            
            // 3. Masukkan nama foto baru ke array data yang akan diupdate
            $dataToUpdate['foto'] = $filename; 
        }

        // Simpan semua perubahan ke database
        $pimpinan->update($dataToUpdate);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        
        if ($pimpinan->foto && File::exists(public_path('foto_pimpinan/' . $pimpinan->foto))) {
            File::delete(public_path('foto_pimpinan/' . $pimpinan->foto));
        }

        $pimpinan->delete();

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data Berhasil Dihapus');
    }
}