@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid p-4">
    
    <div class="alert alert-success shadow-sm d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0 fw-bold">Assalamu'alaikum, {{ Auth::user()->name }} 👋</h5>
            <small class="text-muted">Anda login sebagai <strong>Administrator</strong></small>
        </div>
        <div>
            <span class="badge bg-white text-success border border-success">{{ date('d M Y') }}</span>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-sm h-100 border-0">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h2 class="fw-bold">{{ $jumlahSantri ?? 0 }}</h2>
                    <small class="text-uppercase">Total Santri</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-sm h-100 border-0">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h2 class="fw-bold">{{ $jumlahLaki ?? 0 }}</h2>
                    <small class="text-uppercase">Santri Putra</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-sm h-100 border-0">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h2 class="fw-bold">{{ $jumlahPerempuan ?? 0 }}</h2>
                    <small class="text-uppercase">Santri Putri</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-sm h-100 border-0">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h2 class="fw-bold">{{ $jumlahGuru ?? 0 }}</h2>
                    <small class="text-uppercase text-dark">Total Guru</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold border-bottom-0">
                    📊 Statistik Gender Santri
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="max-width: 350px; width: 100%;">
                        <canvas id="santriChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-success mb-3">
                <div class="card-body text-center">
                    <blockquote class="blockquote mb-0">
                        <p class="mb-3 fs-4" style="font-family: 'Amiri', serif; color: #198754;">
                            "اقْرَأْ بِاسْمِ رَبِّكَ الَّذِي خَلَقَ"
                        </p>
                        <footer class="blockquote-footer mt-2">
                            QS. Al-‘Alaq: 1
                        </footer>
                    </blockquote>
                </div>
            </div>

            <div class="list-group shadow-sm">
                <a href="#" class="list-group-item list-group-item-action fw-bold text-success active" aria-current="true">
                    Menu Cepat
                </a>
                <a href="{{ route('admin.santri.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    Data Santri <i class="bi bi-chevron-right"></i>
                </a>
                <a href="{{ route('admin.guru.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    Data Guru <i class="bi bi-chevron-right"></i>
                </a>
                <a href="{{ route('galeri.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    Kelola Galeri <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('santriChart').getContext('2d');

    // Ambil data dari Blade variable
    const laki = {{ $jumlahLaki ?? 0 }};
    const perempuan = {{ $jumlahPerempuan ?? 0 }};

    // Cek jika data kosong agar chart tidak error
    if (laki === 0 && perempuan === 0) {
        // Dummy data biar chart tetap muncul cantik walau kosong
        var chartData = [1, 1]; 
        var bgColors = ['#e9ecef', '#e9ecef'];
    } else {
        var chartData = [laki, perempuan];
        var bgColors = ['#0d6efd', '#dc3545']; // Biru & Merah
    }

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: chartData,
                backgroundColor: bgColors,
                borderWidth: 3,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 20 }
                }
            }
        }
    });
});
</script>
@endsection