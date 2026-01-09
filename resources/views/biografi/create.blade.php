@extends('layouts.app')

@section('content')
<style>
    :root {
        --dayah-green: #145f3a;
        --dayah-gold: #d4af37;
    }

    .card-form {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        border-top: 5px solid var(--dayah-green);
        background: #fff;
    }

    .form-label {
        font-weight: 700;
        color: var(--dayah-green);
        font-size: 0.9rem;
    }

    .preview-box {
        border: 2px dashed #dee2e6;
        border-radius: 14px;
        padding: 15px;
        background: #f8f9fa;
        text-align: center;
    }

    .preview-img {
        max-height: 260px;
        object-fit: contain;
        border-radius: 12px;
        display: none;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold" style="color: var(--dayah-green); font-family: 'Amiri', serif;">
                    <i class="fas fa-feather-alt me-2"></i> Tulis Sejarah / Profil Baru
                </h3>
                <a href="{{ route('admin.biografi.index') }}"
                   class="btn btn-secondary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>

            {{-- FORM --}}
            <div class="card card-form p-4">
                <form action="{{ route('admin.biografi.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- ERROR --}}
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- KATEGORI & JUDUL --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Kategori Bagian</label>
                                <select name="kategori" class="form-select p-3" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <option value="Sejarah Berdiri">Sejarah Berdiri Dayah</option>
                                    <option value="Profil Pimpinan">Profil Abu Pimpinan (Pendiri)</option>
                                    <option value="Visi & Misi">Visi & Misi</option>
                                    <option value="Manhaj Pendidikan">Manhaj Pendidikan</option>
                                    <option value="Prestasi">Prestasi & Alumni</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label">Judul Tulisan</label>
                                <input type="text"
                                       name="judul"
                                       class="form-control p-3"
                                       placeholder="Contoh: Awal Mula Berdirinya Dayah"
                                       required>
                            </div>
                        </div>
                    </div>

                    {{-- ISI --}}
                    <div class="mb-4">
                        <label class="form-label">Isi Cerita / Penjelasan Lengkap</label>
                        <textarea name="isi"
                                  class="form-control p-3"
                                  rows="10"
                                  placeholder="Tuliskan sejarah lengkap di sini..."
                                  required></textarea>
                    </div>

                    {{-- FOTO --}}
                    <div class="mb-4">
                        <label class="form-label">Foto Pendukung (Opsional)</label>
                        <input type="file"
                               name="foto"
                               class="form-control mb-3"
                               accept="image/*"
                               onchange="previewFoto(this)">
                        <small class="text-muted">
                            Format: JPG, JPEG, PNG • Maks 2MB
                        </small>

                        {{-- PREVIEW --}}
                        <div class="preview-box mt-3">
                            <img id="previewImg" class="preview-img img-fluid">
                            <div id="previewText" class="text-muted">
                                <i class="fas fa-image fa-2x mb-2 opacity-25"></i><br>
                                Preview foto akan tampil di sini
                            </div>
                        </div>
                    </div>

                    {{-- SUBMIT --}}
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit"
                                class="btn btn-success py-3 fw-bold rounded-pill"
                                style="background-color: var(--dayah-green);">
                            <i class="fas fa-save me-2"></i> SIMPAN DATA BIOGRAFI
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- JS PREVIEW FOTO --}}
<script>
function previewFoto(input) {
    const img = document.getElementById('previewImg');
    const text = document.getElementById('previewText');

    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = 'block';
        text.style.display = 'none';
    }
}
</script>
@endsection
