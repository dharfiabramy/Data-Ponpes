@extends('layouts.app')

@section('content')
<style>
    :root { --dayah-green: #145f3a; --dayah-gold: #d4af37; }
    
    .galeri-card {
        border: none; border-radius: 15px; overflow: hidden;
        background: #fff; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .galeri-card:hover { transform: translateY(-10px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }

    .img-wrapper { position: relative; overflow: hidden; height: 200px; }
    .img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    
    /* Badge Kategori Khas Aceh */
    .badge-kategori {
        position: absolute; top: 15px; left: 15px;
        background: var(--dayah-green); color: white;
        padding: 5px 15px; border-radius: 50px; font-size: 0.75rem; font-weight: bold;
    }

    .date-label { font-size: 0.75rem; color: #999; display: block; margin-bottom: 5px; }
    .btn-tambah { background: var(--dayah-green); color: white; border-radius: 50px; padding: 10px 25px; border: none; font-weight: bold; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-family: 'Amiri', serif; color: var(--dayah-green); font-weight: bold;">Dokumentasi Dayah</h2>
            <p class="text-muted">Arsip kegiatan beut kitab dan aktivitas santri.</p>
        </div>
        <button class="btn-tambah shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle me-2"></i> Tambah Foto
        </button>
    </div>

    <div class="row g-4">
        @foreach($galeris as $row)
        <div class="col-md-4 col-sm-6">
            <div class="galeri-card">
                <div class="img-wrapper">
                    <span class="badge-kategori">{{ $row->kategori }}</span>
                    <img src="{{ asset('foto_galeri/'.$row->foto) }}" alt="Foto">
                </div>
                <div class="p-3 text-center">
                    <span class="date-label"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($row->tanggal_kegiatan)->translatedFormat('d M Y') }}</span>
                    <h5 class="fw-bold mb-1" style="color: #333;">{{ $row->judul }}</h5>
                    <p class="text-muted small mb-3">{{ Str::limit($row->deskripsi, 60) }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 border-top pt-3">
                        <form action="{{ route('admin.galeri.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                        </form>
                    </div>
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
                <h5 class="modal-title">Tambah Dokumentasi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="small fw-bold">Kategori Kegiatan</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Beut Kitab">Beut Kitab (Pengajian)</option>
                            <option value="Ibadah">Ibadah / Shalat Jamaah</option>
                            <option value="Meuseuraya">Meuseuraya (Gotong Royong)</option>
                            <option value="PHBI">PHBI (Maulid/Isra' Mi'raj)</option>
                            <option value="Fasilitas">Fasilitas / Bilik Santri</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Judul Foto</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Maulid Nabi 1446 H" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Unggah Foto</label>
                        <input type="file" name="foto" class="form-control" required accept="image/*">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="submit" class="btn btn-success rounded-pill px-4 w-100">Simpan Dokumentasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection