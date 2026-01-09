<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string',
            'nomor_induk'    => 'required|unique:gurus,nomor_induk',
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required|string',
            'tanggal_lahir'  => 'required|date',
            'tempat_tinggal' => 'required|string',
            
            // [BARU] Validasi Bidang Mengajar
            'bidang_mengajar'=> 'required|string', 

            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            // Data Opsional
            'nama_ayah'      => 'nullable|string',
            'nama_ibu'       => 'nullable|string',
            'nik'            => 'nullable|numeric',
            'nik_ayah'       => 'nullable|numeric',
            'nik_ibu'        => 'nullable|numeric',
        ]);

        $filename = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_guru'), $filename);
        }

        Guru::create([
            'nama'            => $request->nama,
            'nomor_induk'     => $request->nomor_induk,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'alamat'          => $request->alamat,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'tempat_tinggal'  => $request->tempat_tinggal,
            
            // [BARU] Simpan Bidang Mengajar ke Database
            'bidang_mengajar' => $request->bidang_mengajar,

            'nama_ayah'       => $request->nama_ayah,
            'nama_ibu'        => $request->nama_ibu,
            'nik'             => $request->nik,
            'nik_ayah'        => $request->nik_ayah,
            'nik_ibu'         => $request->nik_ibu,
            'foto'            => $filename,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama'           => 'required|string',
            // VALIDASI KHUSUS EDIT: Cek unik tapi kecualikan ID guru ini sendiri
            'nomor_induk'    => 'required|unique:gurus,nomor_induk,'.$guru->id, 
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required|string',
            'tanggal_lahir'  => 'required|date',
            'tempat_tinggal' => 'required|string',
            
            // [BARU] Validasi saat update juga wajib ada
            'bidang_mengajar'=> 'required|string',

            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ambil semua data input kecuali foto (bidang_mengajar otomatis masuk disini)
        $data = $request->except(['foto']);

        // Logika Ganti Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($guru->foto && File::exists(public_path('foto_guru/' . $guru->foto))) {
                File::delete(public_path('foto_guru/' . $guru->foto));
            }
            // Upload foto baru
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_guru'), $filename);
            
            $data['foto'] = $filename;
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data Guru Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        if ($guru->foto && File::exists(public_path('foto_guru/' . $guru->foto))) {
            File::delete(public_path('foto_guru/' . $guru->foto));
        }
        $guru->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Data Guru Dihapus');
    }
}