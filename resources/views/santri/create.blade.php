@extends('layouts.app')

@section('content')
<style>
    :root { --dayah-green:#145f3a; }
    .bg-clean{background:#f4f6f9;min-height:100vh;padding:40px 0}
    .card-form{
        background:#fff;border-radius:16px;
        border-top:5px solid var(--dayah-green);
        box-shadow:0 10px 30px rgba(0,0,0,.06);
        padding:40px
    }
    .form-title{
        font-family:'Amiri',serif;
        font-size:2rem;
        color:var(--dayah-green);
        font-weight:bold;
        margin-bottom:30px;
        text-align:center
    }
    label{font-weight:600}
    .btn-simpan{
        background:var(--dayah-green);
        color:#fff;
        border-radius:50px;
        padding:12px 40px;
        font-weight:bold;
        border:none;
        width:100%
    }
    .btn-simpan:hover{background:#0f462b}
</style>

<div class="bg-clean">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-10">

<div class="card-form">
<h1 class="form-title">Tambah Data Santri</h1>

{{-- ERROR --}}
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.santri.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-3">

    {{-- NOMOR INDUK --}}
    <div class="col-md-4">
        <label>Nomor Induk Santri</label>
        <input type="text" name="nomor_induk" class="form-control" required>
    </div>

    {{-- NIK --}}
    <div class="col-md-4">
        <label>NIK</label>
        <input type="number" name="nik" class="form-control">
    </div>

    {{-- JENIS KELAMIN --}}
    <div class="col-md-4">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>

    {{-- NAMA --}}
    <div class="col-md-6">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    {{-- TEMPAT LAHIR --}}
    <div class="col-md-3">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_tinggal" class="form-control" required>
    </div>

    {{-- TANGGAL LAHIR --}}
    <div class="col-md-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>

    {{-- ALAMAT --}}
    <div class="col-md-12">
        <label>Alamat Lengkap</label>
        <textarea name="alamat" rows="3" class="form-control" required></textarea>
    </div>

    {{-- AYAH --}}
    <div class="col-md-6">
        <label>Nama Ayah</label>
        <input type="text" name="nama_ayah" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label>NIK Ayah</label>
        <input type="number" name="nik_ayah" class="form-control">
    </div>

    {{-- IBU --}}
    <div class="col-md-6">
        <label>Nama Ibu</label>
        <input type="text" name="nama_ibu" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label>NIK Ibu</label>
        <input type="number" name="nik_ibu" class="form-control">
    </div>

    {{-- FOTO --}}
    <div class="col-md-12">
        <label>Foto Santri</label>
        <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewFoto(event)">
        <div class="mt-3 text-center">
            <img id="preview" src="https://via.placeholder.com/150"
                 class="rounded-circle shadow"
                 style="width:150px;height:150px;object-fit:cover">
        </div>
    </div>

</div>

<hr class="my-4">

<div class="d-flex justify-content-between">
    <a href="{{ route('admin.santri.index') }}" class="btn btn-light px-4">Batal</a>
    <button type="submit" class="btn-simpan">Simpan Data</button>
</div>

</form>
</div>

</div>
</div>
</div>
</div>

<script>
function previewFoto(e){
    const reader = new FileReader();
    reader.onload = () => document.getElementById('preview').src = reader.result;
    reader.readAsDataURL(e.target.files[0]);
}
</script>
@endsection
