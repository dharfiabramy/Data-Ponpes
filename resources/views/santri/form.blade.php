<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> Data Pribadi Santri</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <!-- Baris 1 -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama" class="form-control" id="nama" 
                           value="{{ old('nama', $santri->nama ?? '') }}" 
                           placeholder="Nama Lengkap" required aria-required="true">
                    <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-floating">
                    <select name="jenis_kelamin" class="form-select" id="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old( $santri->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old( $santri->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    <label for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="col-md-12">
                <div class="form-floating">
                    <input type="text" name="alamat" class="form-control" id="alamat"
                           value="{{ old('alamat', $santri->alamat ?? '') }}" 
                           placeholder="Alamat Lengkap">
                    <label for="alamat">Alamat Lengkap</label>
                </div>
            </div>

            <!-- Baris 3 -->
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="date" name="tanggal_lahir" class="form-control" id="tanggal_lahir"
                           value="{{ old('tanggal_lahir', optional($santri->tanggal_lahir)->format('Y-m-d') ?? '') }}" aria-describedby="tanggalHelp">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <div id="tanggalHelp" class="form-text">Kosongkan jika tidak diketahui</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="tempat_lahir" class="form-control" id="tempat_lahir"
                           value="{{ old('tempat_lahir', $santri->tempat_lahir ?? '') }}" 
                           placeholder="Tempat Lahir">
                    <label for="tempat_lahir">Tempat Lahir</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="tempat_tinggal" class="form-control" id="tempat_tinggal"
                           value="{{ old('tempat_tinggal', $santri->tempat_tinggal ?? '') }}" 
                           placeholder="Tempat Tinggal">
                    <label for="tempat_tinggal">Tempat Tinggal</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Data Orang Tua</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <!-- Baris 1 -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama_ayah" class="form-control" id="nama_ayah"
                           value="{{ old('nama_ayah', $santri->nama_ayah ?? '') }}" 
                           placeholder="Nama Ayah">
                    <label for="nama_ayah">Nama Ayah</label>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama_ibu" class="form-control" id="nama_ibu"
                           value="{{ old('nama_ibu', $santri->nama_ibu ?? '') }}" 
                           placeholder="Nama Ibu">
                    <label for="nama_ibu">Nama Ibu</label>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik" class="form-control" id="nik"
                           value="{{ old('nik', $santri->nik ?? '') }}" 
                           placeholder="NIK Santri">
                    <label for="nik">NIK Santri</label>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik_ayah" class="form-control" id="nik_ayah"
                           value="{{ old('nik_ayah', $santri->nik_ayah ?? '') }}" 
                           placeholder="NIK Ayah">
                    <label for="nik_ayah">NIK Ayah</label>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik_ibu" class="form-control" id="nik_ibu"
                           value="{{ old('nik_ibu', $santri->nik_ibu ?? '') }}" 
                           placeholder="NIK Ibu">
                    <label for="nik_ibu">NIK Ibu</label>
                </div>
            </div>

            <!-- Tambah nomor telepon orang tua -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nomor_telepon_ayah" class="form-control" id="nomor_telepon_ayah"
                           value="{{ old('nomor_telepon_ayah', $santri->nomor_telepon_ayah ?? '') }}" 
                           placeholder="Nomor Telepon Ayah">
                    <label for="nomor_telepon_ayah">Nomor Telepon Ayah</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nomor_telepon_ibu" class="form-control" id="nomor_telepon_ibu"
                           value="{{ old('nomor_telepon_ibu', $santri->nomor_telepon_ibu ?? '') }}" 
                           placeholder="Nomor Telepon Ibu">
                    <label for="nomor_telepon_ibu">Nomor Telepon Ibu</label>
                </div>
            </div>

            <div class="col-12">
                <div class="form-floating">
                    <textarea name="alamat_orang_tua" class="form-control" id="alamat_orang_tua" placeholder="Alamat Orang Tua" style="height: 100px">{{ old('alamat_orang_tua', $santri->alamat_orang_tua ?? '') }}</textarea>
                    <label for="alamat_orang_tua">Alamat Orang Tua</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i> Data Akademik</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <!-- Baris 1 -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nomor_induk" class="form-control" id="nomor_induk"
                           value="{{ old('nomor_induk', $santri->nomor_induk ?? '') }}" 
                           placeholder="Nomor Induk">
                    <label for="nomor_induk">Nomor Induk</label>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-floating">
                    <select name="guru_id" class="form-select" id="guru_id">
                        <option value="">-- Pilih Guru Pembimbing --</option>
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ old( $santri->guru_id ?? '') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                    <label for="guru_id">Guru Pembimbing</label>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="col-md-6">
                <div class="form-floating">
                    <select name="status" class="form-select" id="status">
                        <option value="">-- Pilih Status --</option>
                        <option value="aktif" {{ old('status', $santri->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="alumni" {{ old('status', $santri->status ?? '') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="pindah" {{ old('status', $santri->status ?? '') == 'pindah' ? 'selected' : '' }}>Pindah</option>
                        <option value="keluar" {{ old('status', $santri->status ?? '') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                    <label for="status">Status</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <textarea name="catatan" class="form-control" id="catatan" 
                              placeholder="Catatan Khusus" style="height: 100px">{{ old('catatan', $santri->catatan ?? '') }}</textarea>
                    <label for="catatan">Catatan Khusus</label>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Card Upload Foto (Hanya satu bagian ini saja yang perlu ada) -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0"><i class="fas fa-camera me-2"></i> Foto Santri</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="foto" class="form-label">Pilih Foto Santri</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*" aria-describedby="fotoHelp">
                    <div id="fotoHelp" class="form-text">Format: JPG/PNG (Maks. 2MB). Ukuran maksimal 2MB.</div>
                    <div id="fotoError" class="form-text text-danger d-none"></div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="image-preview mb-3" style="{{ isset($santri->foto) ? '' : 'display:none;' }}">
                    @if(isset($santri->foto))
                        <img src="{{ asset('storage/'.$santri->foto) }}" class="img-thumbnail rounded-circle" width="150" alt="Foto Santri">
                    @else
                        <img id="fotoPreview" src="#" class="img-thumbnail rounded-circle" width="150" alt="Preview Foto" style="display:none;">
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom CSS untuk Form */
    .card {
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
    }
    
    .form-floating>label {
        padding: 0.8rem 1rem;
        color: #6c757d;
    }
    
    .form-control, .form-select {
        border-radius: 6px;
        padding: 0.8rem 1rem;
        border: 1px solid #ced4da;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
    
    .card-header {
        border-radius: 8px 8px 0 0 !important;
    }
    
    .image-preview-container {
        margin: 0 auto;
        max-width: 200px;
    }
    
    /* Efek hover untuk tombol dan input */
    .btn-success {
        background-color: #198754;
        border-color: #198754;
    }
    
    .btn-success:hover {
        background-color: #157347;
        border-color: #146c43;
    }
    
    /* Warna untuk elemen aktif */
    .form-control:focus, .form-select:focus {
        border-color: #198754;
    }
    
    @media (max-width: 768px) {
        .form-floating>label {
            padding: 0.6rem 0.75rem;
        }
        
        .form-control, .form-select {
            padding: 0.6rem 0.75rem;
        }
    }
</style>

<script>
// Script untuk menampilkan preview foto dan validasi sederhana
(function(){
    const input = document.getElementById('foto');
    const preview = document.getElementById('fotoPreview');
    const previewContainer = document.querySelector('.image-preview');
    const errorEl = document.getElementById('fotoError');

    function resetPreview() {
        if (preview) preview.style.display = 'none';
        if (previewContainer) previewContainer.style.display = 'none';
    }

    input.addEventListener('change', function(e) {
        const file = e.target.files[0];
        errorEl.classList.add('d-none');
        errorEl.textContent = '';

        if (!file) {
            resetPreview();
            return;
        }

        const allowed = ['image/png', 'image/jpeg', 'image/jpg'];
        if (!allowed.includes(file.type)) {
            errorEl.textContent = 'Format file tidak didukung. Gunakan JPG/PNG.';
            errorEl.classList.remove('d-none');
            input.value = '';
            resetPreview();
            return;
        }

        const maxBytes = 2 * 1024 * 1024; // 2MB
        if (file.size > maxBytes) {
            errorEl.textContent = 'Ukuran file terlalu besar. Maks 2MB.';
            errorEl.classList.remove('d-none');
            input.value = '';
            resetPreview();
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            if (previewContainer) previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    });
})();
</script>