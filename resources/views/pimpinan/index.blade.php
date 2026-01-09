@extends('layouts.app')

@section('content')
<style>
    :root {
        --pesantren-green: #145f3a;
        --pesantren-gold: #d4af37;
    }

    /* --- STYLE BERSIH & MEWAH --- */
    .btn-action-add {
        background-color: var(--pesantren-green); color: white; border: none;
        border-radius: 50px; padding: 10px 25px; font-weight: 600;
        box-shadow: 0 4px 10px rgba(20, 95, 58, 0.2); transition: 0.3s;
    }
    .btn-action-add:hover { background-color: #0f462b; color: #fff; transform: translateY(-2px); }

    /* --- KARTU PIMPINAN --- */
    .card-clean {
        background: #fff;
        border-radius: 15px;
        /* Hapus border atas agar terlihat lebih clean seperti referensi */
        /* border-top: 5px solid var(--pesantren-green); */ 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); /* Bayangan halus */
        padding: 0; /* Padding diatur manual di dalam */
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden; /* Agar efek hover rapi */
        position: relative;
    }
    
    /* Garis Hijau aksen di atas kartu (opsional, tipis saja) */
    .card-clean::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
        background: var(--pesantren-green); border-radius: 15px 15px 0 0;
    }

    .card-clean:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    /* --- AREA FOTO CUT-OUT --- */
    .photo-wrapper {
        padding-top: 30px;
        padding-bottom: 10px;
        background: linear-gradient(to bottom, #ffffff 0%, #fcfcfc 100%); /* Gradasi sangat halus */
        min-height: 240px;
        display: flex;
        align-items: flex-end; /* Foto menapak di bawah area wrapper */
        justify-content: center;
    }

    .avatar-clean {
        width: 100%;
        max-width: 220px; /* Batasi lebar agar proporsional */
        height: 230px;    /* Tinggi diperbesar */
        object-fit: contain; /* KUNCI: Agar foto utuh dan tidak terpotong (Cut-Out look) */
        object-position: bottom center; /* Posisi di bawah agar terlihat "berdiri" */
        
        /* HAPUS BORDER & BACKGROUND */
        border-radius: 0; 
        border: none;
        background-color: transparent;
        
        /* KUNCI EFEK PNG TRANSPARAN: Bayangan mengikuti bentuk orangnya */
        filter: drop-shadow(0 8px 10px rgba(0,0,0,0.15)); 
        transition: transform 0.3s ease;
    }

    .card-clean:hover .avatar-clean {
        transform: scale(1.05); /* Zoom sedikit saat hover */
    }

    /* --- AREA TEKS --- */
    .card-body-content {
        padding: 20px 20px 30px;
        background-color: #fff;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        position: relative;
        z-index: 2; /* Di atas foto sedikit jika perlu */
    }

    .role-text {
        color: var(--pesantren-green);
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    
    .name-text {
        font-family: 'Amiri', serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .info-box {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 20px;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 8px;
        width: 100%;
    }

    /* --- BUTTONS --- */
    .btn-detail {
        background-color: transparent;
        color: var(--pesantren-green);
        border: 2px solid var(--pesantren-green);
        border-radius: 50px;
        padding: 8px 0;
        font-size: 0.9rem;
        font-weight: 700;
        width: 100%;
        display: block;
        transition: 0.3s;
    }
    .btn-detail:hover {
        background-color: var(--pesantren-green);
        color: #fff;
        box-shadow: 0 5px 15px rgba(20, 95, 58, 0.2);
    }

    .action-icons {
        margin-top: 15px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }
    .action-icons a, .action-icons button {
        color: #bbb;
        background: none; border: none; font-size: 1.1rem; transition: 0.3s;
    }
    .action-icons a:hover { color: #f39c12; }
    .action-icons button:hover { color: #e74c3c; }

    /* Modal Styling */
    .modal-photo { width: 100%; height: 250px; object-fit: contain; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; }
    .detail-label { font-size: 0.75rem; color: #999; text-transform: uppercase; }
    .detail-value { font-weight: 600; color: #333; margin-bottom: 10px; }
</style>

<div class="container py-4">
    
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold" style="color: var(--pesantren-green); font-family: 'Amiri', serif;">
                Data Pimpinan Dayah
            </h2>
            <p class="text-muted mb-0">Struktur organisasi dan pimpinan dayah.</p>
        </div>
        <a href="{{ route('admin.pimpinan.create') }}" class="btn-action-add shadow">
            <i class="fas fa-plus me-2"></i> Tambah Pimpinan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @forelse($pimpinans as $pimpinan)
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card-clean">
                
                {{-- 1. AREA FOTO (CUT-OUT) --}}
                <div class="photo-wrapper">
                    @if($pimpinan->foto)
                        {{-- Class 'avatar-clean' sudah diatur untuk PNG transparan --}}
                        <img src="{{ asset('foto_pimpinan/'.$pimpinan->foto) }}" class="avatar-clean" alt="Foto Pimpinan">
                    @else
                        {{-- Fallback jika tidak ada foto --}}
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pimpinan->nama_lengkap) }}&background=transparent&color=145f3a&size=200&bold=true" class="avatar-clean" alt="Inisial">
                    @endif
                </div>

                {{-- 2. AREA DATA --}}
                <div class="card-body-content">
                    <div>
                        <div class="role-text">{{ $pimpinan->jabatan }}</div>
                        <h5 class="name-text">
                            {{ $pimpinan->gelar_depan }} {{ $pimpinan->nama_lengkap }} {{ $pimpinan->gelar_belakang }}
                        </h5>
                        
                        <div class="info-box">
                            @if($pimpinan->pendidikan_terakhir)
                                <i class="fas fa-user-graduate me-1 text-muted"></i> {{ Str::limit($pimpinan->pendidikan_terakhir, 20) }}
                            @else
                                <i class="fas fa-user me-1 text-muted"></i> Pengurus Dayah
                            @endif
                        </div>
                    </div>

                    <div style="width: 100%;">
                        <button type="button" class="btn-detail" data-bs-toggle="modal" data-bs-target="#detailModal{{ $pimpinan->id }}">
                            Lihat Profil
                        </button>

                        <div class="action-icons">
                            <a href="{{ route('admin.pimpinan.edit', $pimpinan->id) }}" title="Edit"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.pimpinan.destroy', $pimpinan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pimpinan ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- MODAL DETAIL --}}
        <div class="modal fade" id="detailModal{{ $pimpinan->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-white">
                        <h5 class="modal-title fw-bold text-success font-amiri">Profil Lengkap</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-5 text-center mb-3 mb-md-0">
                                @if($pimpinan->foto)
                                    <img src="{{ asset('foto_pimpinan/'.$pimpinan->foto) }}" class="img-fluid" style="max-height: 300px; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 250px;">
                                        <i class="fas fa-user fa-5x text-muted opacity-25"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <span class="badge bg-success mb-2">{{ $pimpinan->jabatan }}</span>
                                <h3 class="font-amiri fw-bold mb-3">{{ $pimpinan->gelar_depan }} {{ $pimpinan->nama_lengkap }} {{ $pimpinan->gelar_belakang }}</h3>
                                
                                <div class="row g-3">
                                    <div class="col-6"><div class="detail-label">NIK</div><div class="detail-value">{{ $pimpinan->nik }}</div></div>
                                    <div class="col-6"><div class="detail-label">Pendidikan</div><div class="detail-value">{{ $pimpinan->pendidikan_terakhir }}</div></div>
                                    <div class="col-6"><div class="detail-label">Tempat Lahir</div><div class="detail-value">{{ $pimpinan->tempat_lahir }}</div></div>
                                    <div class="col-6"><div class="detail-label">Tanggal Lahir</div><div class="detail-value">{{ \Carbon\Carbon::parse($pimpinan->tanggal_lahir)->translatedFormat('d F Y') }}</div></div>
                                    <div class="col-12"><div class="detail-label">Alamat</div><div class="detail-value">{{ $pimpinan->alamat_lengkap }}</div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- END MODAL --}}

        @empty
        <div class="col-12 text-center py-5">
            <div class="py-5">
                <i class="fas fa-users-slash fa-3x text-muted mb-3 opacity-25"></i>
                <h5 class="text-muted">Data pimpinan belum ditambahkan.</h5>
            </div>
        </div>
        @endforelse
    </div>
</div>

<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
@endsection