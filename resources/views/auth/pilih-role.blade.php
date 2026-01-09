<!-- resources/views/auth/pilih-role.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <h2>Selamat Datang di Aplikasi</h2>
    <p>Silakan pilih akses sebagai:</p>

    <div class="d-flex justify-content-center gap-4 mt-4">
        <a href="{{ route('beranda.pengunjung') }}" class="btn btn-outline-success">Pengunjung</a>
        <a href="{{ route('login') }}" class="btn btn-primary">Admin / Pengurus</a>
    </div>
</div>

</body>
</html>
