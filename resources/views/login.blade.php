<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Masuk | Pondok Pesantren Darul Ulum</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --dayah-green:#056839;
}
body{
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    background:
      linear-gradient(rgba(5,104,57,.85),rgba(5,104,57,.85)),
      url('/santri.jpg') center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
}
.card-login{
    width:100%;
    max-width:420px;
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 45px rgba(0,0,0,.35);
}
.card-header{
    background:var(--dayah-green);
    color:#fff;
    text-align:center;
    padding:25px;
}
.card-header img{
    width:70px;
    height:70px;
    border-radius:50%;
    border:3px solid #fff;
    margin-bottom:10px;
}
.btn-login{
    background:var(--dayah-green);
    color:#fff;
    border-radius:30px;
    padding:12px;
    font-weight:600;
}
.btn-login:hover{
    background:#044f2b;
    color:#fff;
}
.back-btn{
    position:absolute;
    top:25px;
    left:25px;
}
</style>
</head>

<body>

<a href="{{ url('/') }}" class="btn btn-light back-btn">
    ← Kembali ke Beranda
</a>

<div class="card card-login">
    <div class="card-header">
        <img src="/Logo-pondok.jpg">
        <h4 class="amiri mb-0">Area Masuk</h4>
        <small>Pondok Pesantren Darul Ulum</small>
    </div>

    <div class="card-body p-4">

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-3">
                <label class="fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="fw-semibold">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text" onclick="togglePass()">
                        <i class="fa fa-eye" id="eye"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-login w-100 mb-3">
                MASUK SEKARANG
            </button>

            {{-- 🔥 FIX UTAMA DI SINI --}}
            <p class="text-center small mb-0">
                Belum punya akun?
                <a href="{{ url('/register') }}" class="fw-bold text-success text-decoration-none">
                    Daftar Sekarang
                </a>
            </p>

        </form>
    </div>
</div>

<script>
function togglePass(){
    const p = document.getElementById('password');
    const e = document.getElementById('eye');
    if(p.type === 'password'){
        p.type='text';
        e.classList.replace('fa-eye','fa-eye-slash');
    }else{
        p.type='password';
        e.classList.replace('fa-eye-slash','fa-eye');
    }
}
</script>

</body>
</html>
