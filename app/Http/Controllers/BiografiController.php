<?php

namespace App\Http\Controllers;

use App\Models\Biografi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BiografiController extends Controller
{
    public function index()
    {
        $biografis = Biografi::orderBy('created_at', 'asc')->get();
        return view('biografi.index', compact('biografis'));
    }

    public function create()
    {
        return view('biografi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string',
            'kategori' => 'required|string',
            'isi'      => 'required|string',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filename = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_biografi'), $filename);
        }

        Biografi::create([
            'judul'    => $request->judul,
            'kategori' => $request->kategori,
            'isi'      => $request->isi,
            'foto'     => $filename,
        ]);

        return redirect()
            ->route('admin.biografi.index')
            ->with('success', 'Data biografi berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $biografi = Biografi::findOrFail($id);

        $request->validate([
            'judul' => 'required|string',
            'isi'   => 'required|string',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['judul', 'isi']);

        if ($request->hasFile('foto')) {
            if ($biografi->foto && File::exists(public_path('foto_biografi/' . $biografi->foto))) {
                File::delete(public_path('foto_biografi/' . $biografi->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_biografi'), $filename);
            $data['foto'] = $filename;
        }

        $biografi->update($data);

        return redirect()
            ->route('admin.biografi.index')
            ->with('success', 'Data biografi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $biografi = Biografi::findOrFail($id);

        if ($biografi->foto && File::exists(public_path('foto_biografi/' . $biografi->foto))) {
            File::delete(public_path('foto_biografi/' . $biografi->foto));
        }

        $biografi->delete();

        return redirect()
            ->route('admin.biografi.index')
            ->with('success', 'Data biografi berhasil dihapus');
    }
}
