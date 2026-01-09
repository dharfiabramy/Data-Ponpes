<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Pondok Pesantren Darul Ulum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    {{-- Icon --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --dayah-green: #145f3a;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(rgba(20,95,58,.9), rgba(20,95,58,.9)),
                url('/santri.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
        }

        .auth-header {
            background: var(--dayah-green);
            color: #fff;
            text-align: center;
            padding: 30px 20px;
        }

        .auth-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #fff;
            padding: 6px;
            margin-bottom: 10px;
        }

        .auth-body {
            padding: 30px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-auth {
            background: linear-gradient(135deg, #145f3a, #0f462b);
            border: none;
            color: #fff;
            border-radius: 50px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            transition: .3s;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(20,95,58,.35);
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link i {
            margin-right: 6px;
        }
    </style>
</head>
<body>

{{-- TOMBOL KEMBALI KE LOGIN --}}
<a href="{{ route('login') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Login
</a>

<div class="auth-card">

    {{-- HEADER --}}
    <div class="auth-header">
        <img src="/Logo-pondok.jpg" alt="Logo Dayah">
        <h4 class="fw-bold mb-1" style="font-family: 'Amiri', serif;">Daftar Akun</h4>
        <small>Pondok Pesantren Darul Ulum</small>
    </div>

    {{-- BODY --}}
    <div class="auth-body">

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold small">Role (Peran)</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="pengunjung">Pengunjung</option>
                    <option value="santri">Santri</option>
                    <option value="admin">Admin</option>
                </select>
                <small class="text-muted">Admin dibatasi maksimal 3 akun</small>
            </div>

            <div class="mb-3">
                <label class="fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-4">
                <label class="fw-semibold small">Ulangi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>

            <button class="btn-auth">
                <i class="fas fa-user-plus me-2"></i> DAFTAR SEKARANG
            </button>
        </form>

        <div class="text-center mt-4">
            <small>
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">
                    Login di sini
                </a>
            </small>
        </div>

    </div>
</div>

</body>
</html>
