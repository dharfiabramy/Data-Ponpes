@extends('layouts.app')

@section('content')
<style>
    :root { --dayah-green: #145f3a; --dayah-gold: #d4af37; }
    .card-galeri { border: none; border-radius: 15px; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.08); overflow: hidden; }
    .card-galeri:hover { transform: translateY(-10px); }
    .img-container { position: relative; height: 200px; overflow: hidden; }
    .img-container img { width: 100%; height: 100%; object-fit: cover; }
    .badge-kategori { position: absolute; top: 10px; left: 10px; background: var(--dayah-gold); color: black; font-weight: bold; padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-family: 'Amiri', serif; color: var(--dayah-green); font-weight: bold;">Galeri Dokumentasi</h2>
        <button class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Foto
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @foreach($galeris as $row)
        <div class="col-md-4">
            <div class="card card-galeri h-100">
                <div class="img-container">
                    <span class="badge-kategori">{{ $row->kategori }}</span>
                    <img src="{{ asset('foto_galeri/'.$row->foto) }}" alt="Foto">
                </div>
                <div class="card-body">
                    <small class="text-muted">
                        <i class="far fa-calendar-alt me-1"></i> 
                        {{-- Solusi error format() on null --}}
                        {{ $row->tanggal_kegiatan ? $row->tanggal_kegiatan->format('d M Y') : '-' }}
                    </small>
                    <h5 class="fw-bold mt-2" style="color: var(--dayah-green);">{{ $row->judul }}</h5>
                    <p class="text-muted small">{{ Str::limit($row->deskripsi, 100) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <form action="{{ route('admin.galeri.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Dokumentasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Beut Kitab">Beut Kitab</option>
                            <option value="Meuseuraya">Meuseuraya</option>
                            <option value="PHBI">PHBI</option>
                            <option value="Fasilitas">Fasilitas</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="small fw-bold">Judul</label><input type="text" name="judul" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">Tanggal</label><input type="date" name="tanggal_kegiatan" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="small fw-bold">Foto</label><input type="file" name="foto" class="form-control" required></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-success w-100 rounded-pill">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection