@extends('layouts.app')

@section('content')
<style>
:root{--dayah-green:#145f3a;}
.card-detail{
    border:none;border-radius:14px;
    box-shadow:0 8px 30px rgba(0,0,0,.06);
    border-top:5px solid var(--dayah-green);
}
</style>

<div class="container py-4">

<a href="{{ route('admin.guru.index') }}" class="btn btn-light mb-3">
    ← Kembali
</a>

<div class="card card-detail">
<div class="card-body p-4">

<div class="row g-4">

{{-- FOTO --}}
<div class="col-md-4 text-center">
    @if($guru->foto)
        <img src="{{ asset('foto_guru/'.$guru->foto) }}"
             class="rounded-circle shadow"
             style="width:160px;height:160px;object-fit:cover">
    @else
        <img src="https://ui-avatars.com/api/?name={{ urlencode($guru->nama) }}"
             class="rounded-circle shadow"
             style="width:160px;height:160px">
    @endif

    <h4 class="fw-bold mt-3">{{ $guru->nama }}</h4>
    <span class="badge bg-success">{{ $guru->bidang_mengajar }}</span>
</div>

{{-- DATA --}}
<div class="col-md-8">
<table class="table table-bordered align-middle">
<tr><th width="35%">Nomor Induk</th><td>{{ $guru->nomor_induk }}</td></tr>
<tr><th>NIK</th><td>{{ $guru->nik ?? '-' }}</td></tr>
<tr>
    <th>Jenis Kelamin</th>
    <td>{{ $guru->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</td>
</tr>

{{-- TTL FIX & VALID --}}
<tr>
    <th>Tempat / Tanggal Lahir</th>
    <td>
        {{ $guru->tempat_tinggal ?? '-' }},
        {{ \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d F Y') }}
    </td>
</tr>

<tr><th>Alamat</th><td>{{ $guru->alamat }}</td></tr>
<tr><th>Nama Ayah</th><td>{{ $guru->nama_ayah ?? '-' }}</td></tr>
<tr><th>Nama Ibu</th><td>{{ $guru->nama_ibu ?? '-' }}</td></tr>
<tr><th>NIK Ayah</th><td>{{ $guru->nik_ayah ?? '-' }}</td></tr>
<tr><th>NIK Ibu</th><td>{{ $guru->nik_ibu ?? '-' }}</td></tr>
</table>

<div class="mt-3">
    <a href="{{ route('admin.guru.edit',$guru->id) }}"
       class="btn btn-warning rounded-pill px-4">
        ✏️ Edit Data
    </a>
</div>
</div>

</div>
</div>
</div>
</div>
@endsection
