@extends('layouts.app')

@section('content')
<style>
:root { 
    --dayah-green: #145f3a; 
}

/* CARD */
.card-pesantren {
    border: none;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    background-color: white;
    border-top: 5px solid var(--dayah-green);
}

/* TABLE */
.table-pesantren thead th {
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    padding: 14px;
    background: #fff;
}

.table-pesantren tbody td {
    padding: 14px;
    vertical-align: middle;
}

/* FOTO */
.avatar-table {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* NIS */
.nomor-induk-text {
    font-family: monospace;
    font-weight: bold;
    color: var(--dayah-green);
    background: #e8f5e9;
    padding: 4px 8px;
    border-radius: 6px;
}

/* GENDER */
.badge-gender {
    padding: 5px 10px;
    border-radius: 6px;
    font-weight: bold;
    font-size: 0.8rem;
}
.gender-l { background:#e3f2fd; color:#1976d2; }
.gender-p { background:#fce4ec; color:#c2185b; }

/* AKSI */
.action-container {
    display: flex;
    justify-content: center;
    gap: 6px;
}
.btn-action-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: 0.2s;
}
.btn-view { background:#e8f5e9; color:#2e7d32; }
.btn-edit { background:#fff8e1; color:#fbc02d; }
.btn-delete { background:#ffebee; color:#c62828; }
.btn-action-circle:hover { transform: scale(1.1); }

/* TOMBOL TAMBAH */
.btn-add-santri {
    background: var(--dayah-green);
    color: white;
    border-radius: 50px;
    padding: 10px 25px;
    font-weight: bold;
}
</style>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold" style="color: var(--dayah-green); font-family:'Amiri',serif;">
                <i class="fas fa-users me-2"></i> Database Santri
            </h3>
            <p class="text-muted mb-0">
                Total {{ $santris->count() }} santri terdaftar.
            </p>
        </div>
        <a href="{{ route('admin.santri.create') }}" class="btn-add-santri">
            <i class="fas fa-plus me-2"></i> Tambah Santri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- TABEL --}}
    <div class="card card-pesantren">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-pesantren mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>TTL</th>
                            <th>Wali (Ayah)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($santris as $santri)
                        <tr>
                            <td class="text-muted fw-bold">{{ $loop->iteration }}</td>

                            {{-- FOTO --}}
                            <td>
                                @if($santri->foto)
                                    <img src="{{ asset('foto_santri/'.$santri->foto) }}" class="avatar-table">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($santri->nama) }}&background=random&color=fff"
                                         class="avatar-table">
                                @endif
                            </td>

                            {{-- NIS --}}
                            <td>
                                <span class="nomor-induk-text">
                                    {{ $santri->nomor_induk ?? '-' }}
                                </span>
                            </td>

                            {{-- NAMA --}}
                            <td class="fw-bold">{{ $santri->nama }}</td>

                            {{-- GENDER --}}
                            <td>
                                @if($santri->jenis_kelamin == 'L')
                                    <span class="badge-gender gender-l">L</span>
                                @else
                                    <span class="badge-gender gender-p">P</span>
                                @endif
                            </td>

                            {{-- TTL (SOLUSI FINAL) --}}
                            <td>
                                <strong>{{ $santri->tempat_tinggal }}</strong><br>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($santri->tanggal_lahir)->translatedFormat('d M Y') }}
                                </small>
                            </td>

                            {{-- WALI --}}
                            <td>{{ $santri->nama_ayah }}</td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="action-container">
                                    <button class="btn-action-circle btn-view"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailModal{{ $santri->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <a href="{{ route('admin.santri.edit',$santri->id) }}"
                                       class="btn-action-circle btn-edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.santri.destroy',$santri->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus data santri ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-action-circle btn-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada data santri.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
