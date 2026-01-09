@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">📋 Detail Santri</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Data Santri -->
        <div class="col-md-8">
            <table class="table table-striped table-bordered">
                <tr><th>Nama</th><td>{{ $santri->nama }}</td></tr>
                <tr><th>Jenis Kelamin</th><td>{{ $santri->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><th>Alamat</th><td>{{ $santri->alamat }}</td></tr>
                <tr><th>Tanggal Lahir</th><td>{{ $santri->tanggal_lahir ? $santri->tanggal_lahir->format('d-m-Y') : '-' }}</td></tr>
                <tr><th>Tempat Lahir</th><td>{{ $santri->tempat_lahir ?? '-' }}</td></tr>
                <tr><th>NIK</th><td>{{ $santri->nik ?? '-' }}</td></tr>
                <tr><th>Nama Ayah</th><td>{{ $santri->nama_ayah ?? '-' }}</td></tr>
                <tr><th>Nama Ibu</th><td>{{ $santri->nama_ibu ?? '-' }}</td></tr>
                <tr><th>Nomor Telepon Ayah</th><td>{{ $santri->nomor_telepon_ayah ?? '-' }}</td></tr>
                <tr><th>Nomor Telepon Ibu</th><td>{{ $santri->nomor_telepon_ibu ?? '-' }}</td></tr>
                <tr><th>Alamat Orang Tua</th><td>{{ $santri->alamat_orang_tua ?? '-' }}</td></tr>
                <tr><th>NIK Ayah</th><td>{{ $santri->nik_ayah ?? '-' }}</td></tr>
                <tr><th>NIK Ibu</th><td>{{ $santri->nik_ibu ?? '-' }}</td></tr>
                <tr><th>Status</th><td>{{ $santri->status ?? '-' }}</td></tr>
            </table>
            <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">← Kembali ke Data Santri</a>
        </div>

        <!-- Foto Santri -->
        <div class="col-md-4 text-center">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    Foto Santri
                </div>
                <div class="card-body">
                    @if($santri->foto)
                        <img src="{{ asset('storage/'.$santri->foto) }}" alt="Foto Santri" class="img-fluid rounded">
                    @else
                        <img src="https://via.placeholder.com/250x300?text=Foto+Santri" alt="Foto Santri" class="img-fluid rounded">
                        <p class="mt-2 text-muted">Gambar sementara</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
