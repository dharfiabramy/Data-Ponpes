<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SantriController extends Controller
{
    public function index()
    {
        $santris = Santri::orderByRaw('CAST(nomor_induk AS UNSIGNED) ASC')->get();
        return view('santri.index', compact('santris'));
    }

    public function create()
    {
        return view('santri.create');
    }

    public function store(Request $request)
    {
        // ✅ VALIDASI SESUAI MODEL
        $request->validate([
            'nomor_induk'   => 'required|unique:santris,nomor_induk',
            'nama'          => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_tinggal'=> 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'nama_ayah'     => 'required|string',
            'nama_ibu'      => 'required|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ UPLOAD FOTO
        $filename = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto_santri'), $filename);
        }

        // ✅ SIMPAN SESUAI FILLABLE MODEL
        Santri::create([
            'nomor_induk'   => $request->nomor_induk,
            'nik'           => $request->nik,
            'nama'          => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_tinggal'=> $request->tempat_tinggal,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'nama_ayah'     => $request->nama_ayah,
            'nik_ayah'      => $request->nik_ayah,
            'nama_ibu'      => $request->nama_ibu,
            'nik_ibu'       => $request->nik_ibu,
            'foto'          => $filename,
        ]);

        return redirect()
            ->route('admin.santri.index')
            ->with('success', 'Data Santri berhasil disimpan');
    }

    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        return view('santri.edit', compact('santri'));
    }

    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'nomor_induk' => 'required|unique:santris,nomor_induk,' . $santri->id,
            'nama'        => 'required|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');
    
        if ($request->hasFile('foto')) {
            if ($santri->foto && File::exists(public_path('foto_santri/'.$santri->foto))) {
                File::delete(public_path('foto_santri/'.$santri->foto));
            }

            $file = $request->file('foto');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('foto_santri'), $filename);
        };

        $santri->update($data + ['foto' => $filename]);

        return redirect()
            ->route('admin.santri.index')
            ->with('success', 'Data Santri berhasil diperbarui');
    }
}        

    