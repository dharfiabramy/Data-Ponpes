@php
use App\Models\Biografi;
use App\Models\Galeri;

$sejarah = Biografi::where('kategori', 'LIKE', '%Sejarah%')
            ->orderBy('created_at', 'asc')
            ->first();

$galeris = Galeri::orderBy('created_at', 'desc')->get();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pondok Pesantren Darul Ulum</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --dayah-green:#056839;
    --dayah-dark:#034d2a;
}
body{
    font-family:'Poppins',sans-serif;
    background:#f8f9fa;
}
.section-title{
    color:var(--dayah-green);
    font-weight:700;
}
.navbar{background:var(--dayah-green)}
.navbar-brand,.nav-link{color:#fff!important}

.hero{
    background:
    linear-gradient(rgba(5,104,57,.75),rgba(5,104,57,.75)),
    url('/santri.jpg') center/cover no-repeat;
    padding:150px 0;
    color:#fff;
    text-align:center;
}
.hero-logo{
    width:140px;height:140px;border-radius:50%;
    border:4px solid rgba(255,255,255,.9);
    margin-bottom:25px;
}
.about-box,.visi-card,.contact-card{
    background:#fff;
    border-radius:16px;
    padding:30px;
    box-shadow:0 8px 28px rgba(0,0,0,.06);
}
.sejarah-img{
    border-radius:16px;
    max-height:380px;
    width:100%;
    object-fit:cover;
    box-shadow:0 10px 28px rgba(0,0,0,.15);
}
.gallery-card{
    border:none;border-radius:16px;overflow:hidden;
    box-shadow:0 10px 28px rgba(0,0,0,.12);
    transition:.35s;
    cursor:pointer;
}
.gallery-card:hover{transform:translateY(-6px)}
.gallery-img{height:240px;width:100%;object-fit:cover}
.gallery-caption{
    position:absolute;bottom:0;left:0;right:0;
    padding:10px 14px;
    background:linear-gradient(transparent,rgba(0,0,0,.75));
    color:#fff;font-weight:600;
}
footer{background:var(--dayah-dark);color:#fff;padding:30px}
</style>
</head>

<body>

{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container">
<a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
<img src="/Logo-pondok.jpg" width="44" height="44" class="rounded-circle me-2">
Darul Ulum
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
<li class="nav-item"><a class="nav-link" href="#sejarah">Sejarah</a></li>
<li class="nav-item"><a class="nav-link" href="#visi">Visi & Misi</a></li>
<li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
<li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>

{{-- 🔥 FIX UTAMA DI SINI --}}
@guest
<li class="nav-item ms-lg-3">
    <a href="{{ url('/login') }}" class="btn btn-outline-light px-4">
        Masuk
    </a>
</li>
@endguest

@auth
<li class="nav-item ms-lg-3">
    <a href="{{ auth()->user()->role === 'admin'
        ? route('admin.dashboard')
        : (auth()->user()->role === 'santri'
            ? route('santri.dashboard')
            : route('pengunjung.dashboard')) }}"
       class="btn btn-outline-light px-4">
        Dashboard
    </a>
</li>
@endauth

</ul>
</div>
</div>
</nav>

{{-- ================= HERO ================= --}}
<section class="hero">
<div class="container" data-aos="zoom-in">
<img src="/Logo-pondok.jpg" class="hero-logo">
<h1 class="amiri">Pondok Pesantren Darul Ulum</h1>
<p class="lead">Dayah Ahlussunnah Wal Jama’ah – Aceh Utara</p>

@guest
<a href="{{ url('/login') }}" class="btn btn-light text-success px-4 mt-3 fw-bold">
Masuk ke Sistem
</a>
@endguest
</div>
</section>

{{-- ================= TENTANG ================= --}}
<section id="tentang" class="py-5">
<div class="container" data-aos="fade-up">
<h2 class="section-title text-center mb-4">Tentang Pesantren</h2>
<div class="about-box text-center">
<p class="lead">
Dayah Darul Ulum merupakan lembaga pendidikan Islam di Aceh Utara
yang berlandaskan Ahlussunnah Wal Jama’ah dan mazhab Syafi’i.
</p>
</div>
</div>
</section>

{{-- ================= SEJARAH ================= --}}
<section id="sejarah" class="py-5 bg-light">
<div class="container" data-aos="fade-up">
<h2 class="section-title text-center mb-4">Sejarah Berdiri</h2>

@if($sejarah)

@if($sejarah->foto)
<div class="text-center mb-4">
<img src="{{ asset('foto_biografi/'.$sejarah->foto) }}" class="sejarah-img">
</div>
@endif

<div class="row justify-content-center">
<div class="col-lg-10">
<div class="about-box">
<h4 class="fw-bold text-success text-center mb-3">
{{ $sejarah->judul }}
</h4>
<div style="text-align:justify;line-height:1.9">
{!! nl2br(e($sejarah->isi)) !!}
</div>
</div>
</div>
</div>

@else
<p class="text-center text-muted">Sejarah belum ditambahkan oleh admin.</p>
@endif
</div>
</section>

{{-- ================= GALERI ================= --}}
<section id="galeri" class="py-5">
<div class="container" data-aos="fade-up">
<h2 class="section-title text-center mb-4">Galeri Kegiatan</h2>
<div class="row g-4">
@forelse($galeris as $g)
<div class="col-md-4">
<div class="gallery-card" data-bs-toggle="modal"
data-bs-target="#modalGaleri"
data-img="{{ asset('foto_galeri/'.$g->foto) }}"
data-title="{{ $g->judul ?? 'Kegiatan Dayah' }}">
<div class="position-relative">
<img src="{{ asset('foto_galeri/'.$g->foto) }}" class="gallery-img">
<div class="gallery-caption">{{ $g->judul ?? 'Kegiatan Dayah' }}</div>
</div>
</div>
</div>
@empty
<p class="text-center text-muted">Belum ada galeri.</p>
@endforelse
</div>
</div>
</section>

{{-- ================= KONTAK ================= --}}
<section id="kontak" class="py-5 bg-light">
<div class="container" data-aos="fade-up">
<h2 class="section-title text-center mb-4">Kontak & Lokasi</h2>
<div class="row g-4">
<div class="col-md-5">
<div class="contact-card">
<p><strong>Pimpinan Dayah</strong></p>
<p>📞 Tgk. M. H. Fattah Al-Abdally<br>082367885616</p>
<p>📞 Tgk. Ahmad Dharfi Al-Abramy<br>082210135149</p>
<p>📍 Desa Bayu, Kec. Kuta Makmur, Aceh Utara</p>
</div>
</div>
<div class="col-md-7">
<div class="ratio ratio-16x9 rounded shadow">
<iframe src="https://www.google.com/maps?q=Kuta+Makmur+Aceh+Utara&output=embed"
style="border:0" loading="lazy"></iframe>
</div>
</div>
</div>
</div>
</section>

<footer class="text-center">
<small>© {{ date('Y') }} Pondok Pesantren Darul Ulum – Aceh</small>
</footer>

{{-- MODAL GALERI --}}
<div class="modal fade" id="modalGaleri">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<div class="modal-header bg-success text-white">
<h5 id="modalTitle"></h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
<img id="modalImg" class="img-fluid rounded shadow">
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ once:true });
document.querySelectorAll('.gallery-card').forEach(c=>{
c.onclick=()=>{modalImg.src=c.dataset.img;modalTitle.innerText=c.dataset.title;}
});
</script>

</body>
</html>
