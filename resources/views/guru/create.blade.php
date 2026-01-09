@extends('layouts.app')

@section('content')
<style>
    /* STYLE CLEAN PESANTREN */
    :root { --pesantren-green: #145f3a; }
    .bg-clean { background-color: #f4f6f9; min-height: 100vh; padding: 40px 0; }
    .card-form { background: #fff; border-radius: 15px; border-top: 5px solid var(--pesantren-green); box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 40px; }
    .form-title { font-family: 'Amiri', serif; font-size: 2rem; color: var(--pesantren-green); font-weight: bold; margin-bottom: 30px; text-align: center; }
    .section-label { color: var(--pesantren-green); font-weight: bold; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
    .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #ddd; }
    .form-control:focus, .form-select:focus { border-color: var(--pesantren-green); box-shadow: 0 0 0 0.2rem rgba(20, 95, 58, 0.15); }
    .btn-simpan { background: var(--pesantren-green); color: white; border-radius: 50px; padding: 12px 40px; font-weight: bold; border: none; width: 100%; transition: 0.3s; }
    .btn-simpan:hover { background: #0f462b; transform: translateY(-2px); }
</style>

<div class="bg-clean">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card-form">
                    <h1 class="form-title">Tambah Data Guru</h1>
                    <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            {{-- KIRI --}}
                            <div class="col-md-7 border-end pe-md-4">
                                <div class="section-label">Data Pribadi</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6"><label>Nomor Induk / NIP</label><input type="text" name="nomor_induk" class="form-control" required></div>
                                    <div class="col-md-6"><label>NIK (KTP)</label><input type="number" name="nik" class="form-control"></div>
                                    <div class="col-12"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" placeholder="Tgk. Nama Lengkap" required></div>
                                    
                                    {{-- DROPDOWN BIDANG MENGAJAR KHAS ACEH --}}
                                    <div class="col-12">
                                        <label class="fw-bold text-success">Bidang Mengajar (Kitab)</label>
                                        <select name="bidang_mengajar" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Kitab / Bidang --</option>
                                            <option value="Fiqh (Hukum Islam)">Fiqh (Hukum Islam) - Cth: Bajuri, Mahalli</option>
                                            <option value="Nahwu & Shorof">Nahwu & Shorof (Tata Bahasa Arab)</option>
                                            <option value="Tauhid (Aqidah)">Tauhid (Aqidah) - Cth: Kifayatul Awam</option>
                                            <option value="Tasawuf (Akhlaq)">Tasawuf (Akhlaq) - Cth: Ihya Ulumuddin</option>
                                            <option value="Tafsir Al-Qur'an">Tafsir Al-Qur'an</option>
                                            <option value="Hadits & Ilmu Hadits">Hadits & Ilmu Hadits</option>
                                            <option value="Tarikh (Sejarah Islam)">Tarikh (Sejarah Islam)</option>
                                            <option value="Ushul Fiqh">Ushul Fiqh</option>
                                            <option value="Mantiq (Logika)">Mantiq (Logika)</option>
                                            <option value="Tajwid & Qira'at">Tajwid & Qira'at</option>
                                            <option value="Pengajar Umum">Pengajar Umum / Wali Kelas</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6"><label>Tempat Lahir</label><input type="text" name="tempat_tinggal" class="form-control" required></div>
                                    <div class="col-md-6"><label>Tgl Lahir</label><input type="date" name="tanggal_lahir" class="form-control" required></div>
                                    <div class="col-md-6"><label>Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                                    <div class="col-12"><label>Alamat Lengkap</label><textarea name="alamat" class="form-control" rows="2" required></textarea></div>
                                </div>
                            </div>

                            {{-- KANAN: FOTO (Sama seperti sebelumnya) --}}
                            <div class="col-md-5 ps-md-4 d-flex flex-column">
                                <div class="section-label">Foto Profil</div>
                                <div class="text-center p-3 bg-light rounded">
                                    <img id="previewFoto" src="https://via.placeholder.com/150?text=FOTO" class="rounded-circle border border-white shadow-sm" style="width:140px; height:140px; object-fit:cover;">
                                    <div class="mt-3">
                                        <input type="file" name="foto" class="form-control" onchange="previewImage(event)">
                                    </div>
                                </div>
                                <div class="mt-auto pt-4">
                                    <a href="{{ route('admin.guru.index') }}" class="btn btn-light w-100 mb-2 border">Batal</a>
                                    <button type="submit" class="btn-simpan">Simpan Data</button>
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
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){ document.getElementById("previewFoto").src = reader.result; }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection