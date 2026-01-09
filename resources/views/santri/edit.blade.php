@extends('layouts.app')

@section('content')
<style>
    :root { --pesantren-green: #145f3a; }
    .bg-clean { background-color: #f4f6f9; min-height: 100vh; padding: 40px 0; }
    .card-form { background: #fff; border-radius: 15px; border-top: 5px solid var(--pesantren-green); box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 40px; }
    .btn-update { background: #f39c12; color: white; border-radius: 50px; padding: 12px 40px; font-weight: bold; border: none; width: 100%; transition: 0.3s; }
    .btn-update:hover { background: #d35400; transform: translateY(-2px); }
</style>

<div class="bg-clean">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card-form">
                    <h2 class="text-center fw-bold mb-4" style="color: var(--pesantren-green); font-family: 'Amiri', serif;">Edit Data Santri</h2>
                    
                    <form action="{{ route('admin.santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- KOLOM KIRI --}}
                            <div class="col-md-7 border-end pe-md-4">
                                <h6 class="text-success fw-bold border-bottom pb-2 mb-3">Data Pribadi</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label>Nomor Induk (NIS)</label>
                                        <input type="text" name="nomor_induk" class="form-control" value="{{ old('nomor_induk', $santri->nomor_induk) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>NIK Santri</label>
                                        <input type="number" name="nik" class="form-control" value="{{ old('nik', $santri->nik) }}">
                                    </div>
                                    <div class="col-12">
                                        <label>Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $santri->nama) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tempat Lahir</label>
                                        <input type="text" name="tempat_tinggal" class="form-control" value="{{ old('tempat_tinggal', $santri->tempat_tinggal) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $santri->tanggal_lahir ? $santri->tanggal_lahir->format('Y-m-d') : '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label>Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select">
                                            <option value="L" {{ $santri->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ $santri->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label>Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $santri->alamat) }}</textarea>
                                    </div>
                                </div>

                                <h6 class="text-success fw-bold border-bottom pb-2 mb-3">Data Orang Tua</h6>
                                <div class="row g-3">
                                    <div class="col-md-6"><label>Nama Ayah</label><input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $santri->nama_ayah) }}"></div>
                                    <div class="col-md-6"><label>NIK Ayah</label><input type="text" name="nik_ayah" class="form-control" value="{{ old('nik_ayah', $santri->nik_ayah) }}"></div>
                                    <div class="col-md-6"><label>Nama Ibu</label><input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $santri->nama_ibu) }}"></div>
                                    <div class="col-md-6"><label>NIK Ibu</label><input type="text" name="nik_ibu" class="form-control" value="{{ old('nik_ibu', $santri->nik_ibu) }}"></div>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: FOTO --}}
                            <div class="col-md-5 ps-md-4 text-center">
                                <h6 class="text-success fw-bold border-bottom pb-2 mb-3">Foto Santri</h6>
                                @if($santri->foto)
                                    <img id="previewEdit" src="{{ asset('foto_santri/'.$santri->foto) }}" class="rounded-circle shadow mb-3" style="width:140px; height:140px; object-fit:cover;">
                                @else
                                    <img id="previewEdit" src="https://via.placeholder.com/150" class="rounded-circle shadow mb-3" style="width:140px; height:140px;">
                                @endif
                                
                                <input type="file" name="foto" class="form-control" onchange="previewEditImage(event)">
                                <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengganti foto.</small>
                                
                                <div class="mt-4">
                                    <a href="{{ route('admin.santri.index') }}" class="btn btn-light w-100 mb-2 border">Batal</a>
                                    <button type="submit" class="btn-update">Simpan Perubahan</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewEditImage(event) {
        var reader = new FileReader();
        reader.onload = function(){ document.getElementById("previewEdit").src = reader.result; }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection