@extends('layouts.app')

@section('content')
<style>
    /* Style sama seperti Create */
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
                    <h2 class="text-center fw-bold mb-4" style="color: var(--pesantren-green); font-family: 'Amiri', serif;">Edit Data Guru</h2>
                    
                    <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-7 border-end pe-md-4">
                                <h6 class="text-success fw-bold border-bottom pb-2 mb-3">Data Pribadi</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6"><label>Nomor Induk</label><input type="text" name="nomor_induk" class="form-control" value="{{ $guru->nomor_induk }}" required></div>
                                    <div class="col-md-6"><label>NIK</label><input type="number" name="nik" class="form-control" value="{{ $guru->nik }}"></div>
                                    <div class="col-12"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" value="{{ $guru->nama }}" required></div>
                                    
                                    {{-- DROPDOWN EDIT BIDANG --}}
                                    <div class="col-12">
                                        <label class="fw-bold text-success">Bidang Mengajar (Kitab)</label>
                                        <select name="bidang_mengajar" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            @php
                                                $kitabs = [
                                                    "Fiqh (Hukum Islam)", "Nahwu & Shorof", "Tauhid (Aqidah)", 
                                                    "Tasawuf (Akhlaq)", "Tafsir Al-Qur'an", "Hadits & Ilmu Hadits", 
                                                    "Tarikh (Sejarah Islam)", "Ushul Fiqh", "Mantiq (Logika)", 
                                                    "Tajwid & Qira'at", "Pengajar Umum"
                                                ];
                                            @endphp
                                            @foreach($kitabs as $kitab)
                                                <option value="{{ $kitab }}" {{ $guru->bidang_mengajar == $kitab ? 'selected' : '' }}>
                                                    {{ $kitab }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6"><label>Tempat Lahir</label><input type="text" name="tempat_tinggal" class="form-control" value="{{ $guru->tempat_tinggal }}"></div>
                                    <div class="col-md-6"><label>Tgl Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ $guru->tanggal_lahir->format('Y-m-d') }}"></div>
                                    <div class="col-md-6"><label>Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="L" {{ $guru->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option><option value="P" {{ $guru->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option></select></div>
                                    <div class="col-12"><label>Alamat</label><textarea name="alamat" class="form-control" rows="2">{{ $guru->alamat }}</textarea></div>
                                </div>
                            </div>

                            <div class="col-md-5 ps-md-4 text-center">
                                <h6 class="text-success fw-bold border-bottom pb-2 mb-3">Foto Profil</h6>
                                @if($guru->foto)
                                    <img id="previewEdit" src="{{ asset('foto_guru/'.$guru->foto) }}" class="rounded-circle shadow mb-3" style="width:140px; height:140px; object-fit:cover;">
                                @else
                                    <img id="previewEdit" src="https://via.placeholder.com/150" class="rounded-circle shadow mb-3" style="width:140px; height:140px;">
                                @endif
                                <input type="file" name="foto" class="form-control" onchange="previewEditImage(event)">
                                <div class="mt-4">
                                    <a href="{{ route('admin.guru.index') }}" class="btn btn-light w-100 mb-2 border">Batal</a>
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