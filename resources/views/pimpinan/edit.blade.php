@extends('layouts.app')

@section('content')
<style>
    /* STYLE UNTUK TAMPILAN ISLAMI */
    :root { --islamic-green: #0F5132; --islamic-gold: #D4AF37; --cream-bg: #FDFBF7; }
    .font-arab { font-family: 'Amiri', serif; }
    .islamic-bg { background-color: var(--islamic-green); min-height: 100vh; padding-bottom: 50px; background-image: radial-gradient(var(--islamic-gold) 1px, transparent 1px); background-size: 40px 40px; }
    
    .kitab-card { background-color: var(--cream-bg); border: 2px solid var(--islamic-green); border-radius: 10px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    .kitab-header { text-align: center; padding: 20px; background: linear-gradient(to bottom, #ffffff, #f0fdf4); border-bottom: 2px solid var(--islamic-gold); }
    
    /* STYLE KHUSUS INPUT FOTO */
    .photo-upload-box { background: #f8f9fa; border: 2px dashed #ced4da; border-radius: 10px; padding: 20px; text-align: center; transition: all 0.3s; }
    .photo-upload-box:hover { border-color: var(--islamic-green); background: #f0fdf4; }
    .preview-circle { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 4px solid var(--islamic-gold); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    
    /* ORNAMEN SUDUT */
    .corner-ornament { position: absolute; width: 40px; height: 40px; border: 3px solid var(--islamic-gold); z-index: 2; }
    .top-left { top: 15px; left: 15px; border-right: none; border-bottom: none; }
    .top-right { top: 15px; right: 15px; border-left: none; border-bottom: none; }
    .bottom-left { bottom: 15px; left: 15px; border-right: none; border-top: none; }
    .bottom-right { bottom: 15px; right: 15px; border-left: none; border-top: none; }

    .form-label { font-weight: bold; color: var(--islamic-green); font-size: 0.9rem; }
    .btn-simpan { background: linear-gradient(45deg, var(--islamic-green), #0a3d24); border: 1px solid var(--islamic-gold); color: #ffd700; font-weight: bold; }
</style>

<div class="islamic-bg pt-4 px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="kitab-card">
                    {{-- ORNAMEN SUDUT --}}
                    <div class="corner-ornament top-left"></div>
                    <div class="corner-ornament top-right"></div>
                    <div class="corner-ornament bottom-left"></div>
                    <div class="corner-ornament bottom-right"></div>

                    <div class="kitab-header">
                        <h1 class="font-arab fw-bold mb-0 text-success" style="font-size: 2.5rem;">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</h1>
                        <h5 class="mt-2 text-uppercase fw-bold" style="letter-spacing: 1px;">Edit Data Pimpinan</h5>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        {{-- ALERT ERROR --}}
                        @if ($errors->any()) 
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div> 
                        @endif

                        <form action="{{ route('admin.pimpinan.update', $pimpinan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')

                            <div class="row g-4">
                                {{-- KOLOM KIRI: DATA DIRI --}}
                                <div class="col-md-8">
                                    <h6 class="border-bottom pb-2 text-muted mb-3"><i class="fas fa-user me-2"></i> Data Utama</h6>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">NIK (KTP)</label>
                                            <input type="number" name="nik" class="form-control" value="{{ old('nik', $pimpinan->nik) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">No. WhatsApp</label>
                                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pimpinan->no_hp) }}">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Nama Lengkap</label>
                                            <div class="input-group">
                                                <input type="text" name="gelar_depan" class="form-control" placeholder="Gelar Dpn" value="{{ old('gelar_depan', $pimpinan->gelar_depan) }}" style="max-width: 80px;">
                                                <input type="text" name="nama_lengkap" class="form-control fw-bold bg-light" value="{{ old('nama_lengkap', $pimpinan->nama_lengkap) }}" required>
                                                <input type="text" name="gelar_belakang" class="form-control" placeholder="Gelar Blkg" value="{{ old('gelar_belakang', $pimpinan->gelar_belakang) }}" style="max-width: 80px;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tempat Lahir</label>
                                            <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $pimpinan->tempat_lahir) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tanggal Lahir</label>
                                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pimpinan->tanggal_lahir) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Jenis Kelamin</label>
                                            <select name="jenis_kelamin" class="form-select">
                                                <option value="L" {{ $pimpinan->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="P" {{ $pimpinan->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Jabatan</label>
                                            <select name="jabatan" class="form-select" required>
                                                <option value="Pimpinan Utama" {{ $pimpinan->jabatan == 'Pimpinan Utama' ? 'selected' : '' }}>Pimpinan Utama</option>
                                                <option value="Wakil Pimpinan" {{ $pimpinan->jabatan == 'Wakil Pimpinan' ? 'selected' : '' }}>Wakil Pimpinan</option>
                                                <option value="Sekretaris Dayah" {{ $pimpinan->jabatan == 'Sekretaris Dayah' ? 'selected' : '' }}>Sekretaris Dayah</option>
                                                <option value="Bendahara" {{ $pimpinan->jabatan == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                                <option value="Dewan Guru" {{ $pimpinan->jabatan == 'Dewan Guru' ? 'selected' : '' }}>Dewan Guru</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <label class="form-label">Alamat Lengkap</label>
                                        <textarea name="alamat_lengkap" class="form-control" rows="2">{{ old('alamat_lengkap', $pimpinan->alamat_lengkap) }}</textarea>
                                    </div>
                                </div>

                                {{-- KOLOM KANAN: FOTO (LIVE PREVIEW) --}}
                                <div class="col-md-4">
                                    <h6 class="border-bottom pb-2 text-muted mb-3"><i class="fas fa-camera me-2"></i> Foto Profil</h6>
                                    
                                    <div class="photo-upload-box">
                                        {{-- PREVIEW FOTO BULAT --}}
                                        <div class="mb-3 d-flex justify-content-center">
                                            <img id="previewFoto" 
                                                 src="{{ $pimpinan->foto ? asset('foto_pimpinan/'.$pimpinan->foto) : 'https://via.placeholder.com/150?text=FOTO' }}" 
                                                 class="preview-circle" 
                                                 alt="Foto Pimpinan">
                                        </div>
                                        
                                        <label class="btn btn-sm btn-outline-success w-100 mb-2 cursor-pointer">
                                            <i class="fas fa-upload me-1"></i> Pilih Foto Baru
                                            <input type="file" name="foto" class="d-none" accept="image/*" onchange="previewImage(event)">
                                        </label>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Format JPG/PNG, Maks 2MB</small>
                                    </div>

                                    <div class="mt-4">
                                        <label class="form-label">Pendidikan Terakhir</label>
                                        <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $pimpinan->pendidikan_terakhir) }}" placeholder="Contoh: MUDI Mesra">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-success border-opacity-25">
                                <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-light border text-muted px-4 rounded-pill fw-bold">Batal</a>
                                <button type="submit" class="btn btn-simpan px-5 rounded-pill shadow-sm">
                                    <i class="fas fa-save me-1"></i> Perbarui Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">

<script>
    function previewImage(event) {
        var reader = new FileReader();
        var imageField = document.getElementById("previewFoto");
        reader.onload = function(){
            if(reader.readyState == 2){
                imageField.src = reader.result;
            }
        }
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection