<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0">
            <i class="fas fa-chalkboard-teacher me-2"></i> Data Pribadi Guru
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <!-- Nama -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama', $guru->nama ?? '') }}"
                           placeholder="Nama Lengkap" required aria-required="true">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                </div>
            </div>

            <!-- Jenis Kelamin -->
            <div class="col-md-6">
<div class="form-floating mb-3">
    <select class="form-select @error('jenis_kelamin') is-invalid @enderror"
            id="jenis_kelamin" name="jenis_kelamin" required aria-required="true">

        <option value="">-- Pilih Jenis Kelamin --</option>
        <option disabled>-- Pilih L untuk Laki, P untuk Perempuan --</option>

        <option value="L"
            {{ old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>
            Laki-laki
        </option>

        <option value="P"
            {{ old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>
            Perempuan
        </option>
    </select>

    <label for="jenis_kelamin">Jenis Kelamin</label>

    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
            </div>


            <!-- Alamat -->
            <div class="col-md-12">
                <div class="form-floating">
                    <input type="text" name="alamat" class="form-control"
                           value="{{ old('alamat', $guru->alamat ?? '') }}"
                           placeholder="Alamat Lengkap" required>
                    <label>Alamat Lengkap</label>
                </div>
            </div>

            <!-- Tanggal Lahir -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="date" name="tanggal_lahir" class="form-control"
                           value="{{ old('tanggal_lahir', $guru->tanggal_lahir ?? '') }}" aria-describedby="tanggalHelp">
                    <label>Tanggal Lahir</label>
                    <div id="tanggalHelp" class="form-text">Kosongkan jika tidak diketahui</div>
                </div>
            </div>

            <!-- Tempat Tinggal -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="tempat_tinggal" class="form-control"
                           value="{{ old('tempat_tinggal', $guru->tempat_tinggal ?? '') }}"
                           placeholder="Tempat Tinggal">
                    <label>Tempat Tinggal</label>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- DATA ORANG TUA -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i> Data Orang Tua Guru
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama_ayah" class="form-control"
                           value="{{ old('nama_ayah', $guru->nama_ayah ?? '') }}"
                           placeholder="Nama Ayah">
                    <label>Nama Ayah</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nama_ibu" class="form-control"
                           value="{{ old('nama_ibu', $guru->nama_ibu ?? '') }}"
                           placeholder="Nama Ibu">
                    <label>Nama Ibu</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik" class="form-control"
                           value="{{ old('nik', $guru->nik ?? '') }}"
                           placeholder="NIK Guru">
                    <label>NIK Guru</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik_ayah" class="form-control"
                           value="{{ old('nik_ayah', $guru->nik_ayah ?? '') }}"
                           placeholder="NIK Ayah">
                    <label>NIK Ayah</label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="nik_ibu" class="form-control"
                           value="{{ old('nik_ibu', $guru->nik_ibu ?? '') }}"
                           placeholder="NIK Ibu">
                    <label>NIK Ibu</label>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- DATA AKADEMIK -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0">
            <i class="fas fa-id-card me-2"></i> Data Akademik Guru
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="nomor_induk" class="form-control"
                           value="{{ old('nomor_induk', $guru->nomor_induk ?? '') }}"
                           placeholder="Nomor Induk">
                    <label>Nomor Induk</label>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- FOTO GURU -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white py-3" style="background-color: #198754;">
        <h5 class="mb-0">
            <i class="fas fa-camera me-2"></i> Foto Guru
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label" for="foto">Pilih Foto Guru</label>
                    <input type="file" id="foto" name="foto" class="form-control" accept="image/*" aria-describedby="fotoHelp">
                    <div id="fotoHelp" class="form-text">Format: JPG/PNG (Maks. 2MB). Ukuran maksimal 2MB.</div>
                    <div id="fotoError" class="form-text text-danger d-none"></div>
                </div>
            </div>

            <div class="col-md-6 text-center">
                <div class="image-preview mb-3" style="{{ isset($guru->foto) ? '' : 'display:none;' }}">
                    @if(isset($guru->foto))
                        <img src="{{ asset('storage/'.$guru->foto) }}" class="img-thumbnail rounded-circle" width="150" alt="Foto Guru">
                    @else
                        <img id="fotoPreview" src="#" class="img-thumbnail rounded-circle" width="150" alt="Preview Foto" style="display:none;">
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Small visual refinements to match santri form and give nuansa Islami */
    .card { border-radius: 8px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
    .form-control, .form-select { border-radius: 6px; padding: 0.8rem 1rem; border: 1px solid #ced4da; }
    .card-header { border-radius: 8px 8px 0 0 !important; }
    .form-control:focus, .form-select:focus { border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15); }
</style>

<script>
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

        // Basic client-side validation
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

        // Show preview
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
