@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
    :root {
        --dayah-green: #145f3a;
        --dayah-gold: #d4af37;
    }

    /* ================= HEADER ================= */
    .header-dayah {
        background: linear-gradient(135deg, var(--dayah-green), #0f462b);
        color: white;
        padding: 40px;
        border-radius: 15px;
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .header-dayah::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url('https://www.transparenttextures.com/patterns/arabesque.png');
        opacity: 0.1;
        pointer-events: none;
    }

    /* ================= CARD ================= */
    .card-bio {
        border: none;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 25px rgba(0,0,0,0.06);
        margin-bottom: 35px;
        border-left: 6px solid var(--dayah-gold);
        transition: 0.3s;
        position: relative;
    }

    .card-bio:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }

    /* ================= FOTO CARD ================= */
    .bio-img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        object-position: top;
        border-radius: 14px;
        background-color: #f4f6f5;
    }

    /* ================= FOTO MODAL ================= */
    .modal-img {
        max-height: 420px;
        width: auto;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .badge-aceh {
        background-color: var(--dayah-gold);
        color: #fff;
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .dropcap {
        font-family: 'Amiri', serif;
        font-size: 3.2rem;
        float: left;
        line-height: 0.8;
        margin-right: 10px;
        color: var(--dayah-green);
    }

    /* ================= DRAG HANDLE ================= */
    .drag-handle {
        cursor: grab;
        color: #bbb;
        font-size: 1.1rem;
        padding: 4px 6px;
    }
    .drag-handle:hover {
        color: var(--dayah-green);
    }
</style>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="header-dayah shadow mb-5">
        <h1 style="font-family: 'Amiri', serif; font-weight: bold;">
            Profil & Sejarah Dayah
        </h1>
        <p class="opacity-75 mb-3">
            Mengenal lebih dekat perjalanan Dayah Darul Ulum
        </p>

        <a href="{{ route('admin.biografi.create') }}"
           class="btn btn-light text-success fw-bold rounded-pill px-4 shadow-sm"
           style="position: relative; z-index: 10;">
            <i class="fas fa-feather-alt me-2"></i> Tulis Sejarah / Profil
        </a>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- LIST DATA --}}
    <div class="row" id="sortable">
        @forelse($biografis as $row)
            <div class="col-12" data-id="{{ $row->id }}">
                <div class="card card-bio p-4">
                    <div class="row align-items-center {{ $loop->iteration % 2 == 0 ? 'flex-row-reverse' : '' }}">

                        {{-- FOTO --}}
                        <div class="col-md-5 mb-3 mb-md-0">
                            @if($row->foto)
                                <img src="{{ asset('foto_biografi/'.$row->foto) }}"
                                     class="bio-img w-100"
                                     alt="Foto Biografi">
                            @else
                                <div class="bio-img d-flex align-items-center justify-content-center text-muted">
                                    <i class="fas fa-mosque fa-3x opacity-25"></i>
                                </div>
                            @endif
                        </div>

                        {{-- KONTEN --}}
                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge-aceh">{{ $row->kategori }}</span>

                                {{-- CRUD + DRAG --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="drag-handle" title="Geser untuk urutkan">
                                        <i class="fas fa-grip-vertical"></i>
                                    </span>

                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $row->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form action="{{ route('admin.biografi.destroy', $row->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <h2 style="font-family: 'Amiri', serif; color: var(--dayah-green); font-weight: bold;">
                                {{ $row->judul }}
                            </h2>

                            <div class="mt-3 text-muted" style="text-align: justify; line-height: 1.8;">
                                <span class="dropcap">{{ substr($row->isi, 0, 1) }}</span>
                                {{ Str::limit($row->isi, 380) }}
                            </div>

                            <button class="btn btn-link text-success p-0 mt-2 fw-bold text-decoration-none"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBaca{{ $row->id }}">
                                Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL BACA --}}
            <div class="modal fade" id="modalBaca{{ $row->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">{{ $row->judul }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4" style="line-height: 2; font-size: 0.95rem;">
                            @if($row->foto)
                                <img src="{{ asset('foto_biografi/'.$row->foto) }}"
                                     class="modal-img d-block mx-auto mb-4">
                            @endif

                            <div class="text-muted text-justify">
                                {!! nl2br(e($row->isi)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL EDIT --}}
            <div class="modal fade" id="modalEdit{{ $row->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Edit Biografi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="{{ route('admin.biografi.update', $row->id) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="fw-bold">Judul</label>
                                    <input type="text" name="judul" class="form-control" value="{{ $row->judul }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Isi</label>
                                    <textarea name="isi" class="form-control" rows="8" required>{{ $row->isi }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Ganti Foto</label>
                                    <input type="file" name="foto" class="form-control">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-warning w-100 fw-bold">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-book-open fa-4x text-muted mb-3 opacity-25"></i>
                <h5 class="text-muted">Belum ada sejarah atau profil yang ditulis.</h5>
            </div>
        @endforelse
    </div>
</div>

<script>
new Sortable(document.getElementById('sortable'), {
    animation: 150,
    handle: '.drag-handle'
});
</script>
@endsection
