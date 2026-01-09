@extends('layouts.app')

@section('content')
<style>
    /* --- STYLE ISLAMI (SAMA SEPERTI SEBELUMNYA) --- */
    :root { --islamic-green: #0F5132; --islamic-gold: #D4AF37; --cream-bg: #FDFBF7; }
    .font-arab { font-family: 'Amiri', serif; }
    .islamic-bg { background-color: var(--islamic-green); background-image: radial-gradient(var(--islamic-gold) 1px, transparent 1px), radial-gradient(var(--islamic-gold) 1px, transparent 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px; min-height: 100vh; padding-bottom: 50px; }
    .kitab-card { background-color: var(--cream-bg); border: 2px solid var(--islamic-green); position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border-radius: 8px; overflow: hidden; }
    .kitab-card::before { content: ''; position: absolute; top: 5px; left: 5px; right: 5px; bottom: 5px; border: 1px solid var(--islamic-gold); pointer-events: none; border-radius: 4px; z-index: 1; }
    .corner-ornament { position: absolute; width: 30px; height: 30px; border: 3px solid var(--islamic-gold); z-index: 2; }
    .top-left { top: 10px; left: 10px; border-right: none; border-bottom: none; }
    .top-right { top: 10px; right: 10px; border-left: none; border-bottom: none; }
    .bottom-left { bottom: 10px; left: 10px; border-right: none; border-top: none; }
    .bottom-right { bottom: 10px; right: 10px; border-left: none; border-top: none; }
    .kitab-header { text-align: center; padding: 25px 15px 15px; background: linear-gradient(to bottom, #ffffff, #f0fdf4); border-bottom: 1px solid var(--islamic-gold); }
    .section-title { color: var(--islamic-green); font-weight: bold; font-size: 0.95rem; text-transform: uppercase; border-left: 3px solid var(--islamic-gold); padding-left: 10px; margin-bottom: 15px; background: rgba(212, 175, 55, 0.1); padding: 6px 10px; border-radius: 0 4px 4px 0; }
    .form-control, .form-select { border: 1px solid #ced4da; border-radius: 4px; padding: 8px 12px; font-size: 0.95rem; }
    .form-control:focus, .form-select:focus { border-color: var(--islamic-gold); box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25); }
    .btn-simpan { background: linear-gradient(45deg, var(--islamic-green), #0a3d24); border: 1px solid var(--islamic-gold); color: #ffd700; }
    .btn-simpan:hover { background: #0a3d24; color: white; }
</style>

<div class="islamic-bg pt-4 px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <div class="kitab-card">
                    {{-- ORNAMEN --}}
                    <div class="corner-ornament top-left"></div>
                    <div class="corner-ornament top-right"></div>
                    <div class="corner-ornament bottom-left"></div>
                    <div class="corner-ornament bottom-right"></div>

                    {{-- HEADER --}}
                    <div class="kitab-header position-relative">
                        <h1 class="font-arab fw-bold mb-1" style="font-size: 2.2rem; color: var(--islamic-green); line-height: 1.2;">
                            بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم
                        </h1>
                        <div class="d-flex justify-content-center mb-2">
                            <div style="width: 120px; height: 2px; background: radial-gradient(circle, var(--islamic-gold) 0%, transparent 100%);"></div>
                        </div>
                        <h5 class="fw-bold text-uppercase mb-0" style="letter-spacing: 1px; color: #333; font-size: 1.1rem;">
                            Tambah Data Pimpinan
                        </h5>
                    </div>

                    {{-- BODY --}}
                    <div class="card-body p-4">
                        
                        {{-- ALERT ERROR (Jika ada) --}}
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.pimpinan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- BAGIAN A --}}
                            <div class="mb-4">
                                <div class="section-title"><i class="fas fa-user-circle me-2"></i> A. Identitas Pribadi</div>
                                <div class="row g-3">
                                    <div class="col-md-4"><label class="form-label fw-bold small text-secondary mb-1">NIK (KTP)</label><input type="number" name="nik" class="form-control" placeholder="Nomor KTP" required></div>
                                    <div class="col-md-4"><label class="form-label fw-bold small text-secondary mb-1">Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="L">Laki-laki (Tgk)</option><option value="P">Perempuan (Umi)</option></select></div>
                                    <div class="col-md-4"><label class="form-label fw-bold small text-secondary mb-1">WhatsApp</label><input type="text" name="no_hp" class="form-control" placeholder="08xx-xxxx-xxxx"></div>
                                    <div class="col-md-2"><label class="form-label fw-bold small text-secondary mb-1">Gelar Dpn</label><input type="text" name="gelar_depan" class="form-control" placeholder="Tgk."></div>
                                    <div class="col-md-8"><label class="form-label fw-bold small text-success mb-1">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control fw-bold" style="background-color: #f9fff9;" placeholder="Nama sesuai KTP" required></div>
                                    <div class="col-md-2"><label class="form-label fw-bold small text-secondary mb-1">Gelar Blkg</label><input type="text" name="gelar_belakang" class="form-control" placeholder="S.Pd"></div>
                                    <div class="col-md-6"><label class="form-label fw-bold small text-secondary mb-1">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" required></div>
                                    <div class="col-md-6"><label class="form-label fw-bold small text-secondary mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" required></div>
                                </div>
                            </div>

                            {{-- BAGIAN B --}}
                            <div class="mb-4">
                                <div class="section-title"><i class="fas fa-mosque me-2"></i> B. Amanah & Pendidikan</div>
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label fw-bold small text-secondary mb-1">Jabatan</label><select name="jabatan" class="form-select" required><option value="">-- Pilih Jabatan --</option><option value="Pimpinan Utama">Pimpinan Utama</option><option value="Wakil Pimpinan">Wakil Pimpinan</option><option value="Sekretaris Dayah">Sekretaris Dayah</option><option value="Bendahara">Bendahara</option><option value="Dewan Guru">Dewan Guru</option></select></div>
                                    <div class="col-md-6"><label class="form-label fw-bold small text-secondary mb-1">Alumni / Pendidikan</label><input type="text" name="pendidikan_terakhir" class="form-control" placeholder="Contoh: MUDI Mesra"></div>
                                    
                                    {{-- === BAGIAN UPLOAD FOTO DENGAN PREVIEW (UPDATE TERBARU) === --}}
                                    <div class="col-12 mt-3">
                                        <div class="card bg-light border-0 p-3 rounded-3">
                                            <label class="form-label fw-bold text-success mb-2"><i class="fas fa-camera me-1"></i> Foto Pimpinan</label>
                                            <div class="d-flex align-items-center gap-4">
                                                
                                                {{-- Input File di Kiri --}}
                                                <div class="flex-grow-1">
                                                    <input type="file" name="foto" id="inputFoto" class="form-control" accept="image/*" onchange="previewImage(event)">
                                                    <small class="text-muted fst-italic mt-1 d-block">
                                                        *Format: JPG/PNG, Maksimal 2MB.
                                                    </small>
                                                </div>

                                                {{-- Preview Bulat di Kanan (Awalnya Kosong/Placeholder) --}}
                                                <div class="flex-shrink-0">
                                                    <img id="previewFoto" src="https://via.placeholder.com/150?text=FOTO" 
                                                         class="rounded-circle border border-3 border-success shadow-sm"
                                                         style="width: 100px; height: 100px; object-fit: cover; display: none;">
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- BAGIAN C --}}
                            <div class="mb-4">
                                <div class="section-title"><i class="fas fa-map-marked-alt me-2"></i> C. Alamat Domisili</div>
                                <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
                            </div>

                            {{-- TOMBOL --}}
                            <div class="d-flex justify-content-end gap-2 pt-3 mt-3 border-top border-success border-opacity-25">
                                <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-light border text-muted px-4 rounded-pill fw-bold small">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-simpan px-5 rounded-pill fw-bold shadow-sm small">
                                    <i class="fas fa-save me-1"></i> Simpan Data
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

{{-- SCRIPT JAVASCRIPT UNTUK PREVIEW --}}
<script>
    function previewImage(event) {
        var reader = new FileReader();
        var imageField = document.getElementById("previewFoto");
        
        reader.onload = function(){
            if(reader.readyState == 2){
                imageField.src = reader.result;
                imageField.style.display = 'block'; // Tampilkan gambar setelah dipilih
            }
        }
        
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection