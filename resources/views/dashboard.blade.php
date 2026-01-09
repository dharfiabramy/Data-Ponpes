@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">
    <div class="row">

        {{-- Konten Dashboard --}}
        <div class="col-md-9">
            <!-- Salam Pembuka -->
            <div class="alert alert-success shadow-sm text-center mb-4">
                <h5 class="mb-0">Assalamu'alaikum Warahmatullahi Wabarakatuh 👋</h5>
                @auth
                    <small>Selamat datang <b>{{ Auth::user()->name }}</b>, Anda login sebagai <b>{{ Auth::user()->role ?? 'Admin/Pengurus' }}</b></small>
                @else
                    <small>Selamat datang di Sistem Informasi Dayah Darul Ulum (Mode Pengunjung)</small>
                @endauth
            </div>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-success shadow-sm">
                        <div class="card-header">Jumlah Santri</div>
                        <div class="card-body text-center">
                            <h3>{{ $jumlahSantri }}</h3>
                            <small>🧕👳 Total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-primary shadow-sm">
                        <div class="card-header">Santri Laki-laki</div>
                        <div class="card-body text-center">
                            <h3>{{ $jumlahLaki }}</h3>
                            <small>👳 Laki-laki</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-danger shadow-sm">
                        <div class="card-header">Santri Perempuan</div>
                        <div class="card-body text-center">
                            <h3>{{ $jumlahPerempuan }}</h3>
                            <small>🧕 Perempuan</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning shadow-sm">
                        <div class="card-header">Jumlah Guru</div>
                        <div class="card-body text-center">
                            <h3>{{ $jumlahGuru }}</h3>
                            <small>👨‍🏫 Guru</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Donut -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <b>📊 Grafik Statistik Santri</b>
                </div>
                <div class="card-body d-flex justify-content-center">
                    <div style="max-width: 300px; max-height: 300px;">
                        <canvas id="santriChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Ayat Al-Qur’an -->
            <div class="card shadow-sm border-success">
                <div class="card-body text-center">
                    <blockquote class="blockquote">
                        <p class="mb-2" style="font-size: 1.2rem;">
                            <em>"اقْرَأْ بِاسْمِ رَبِّكَ الَّذِي خَلَقَ"</em>
                        </p>
                        <footer class="blockquote-footer">
                            Bacalah dengan (menyebut) nama Tuhanmu yang menciptakan.
                            <cite>– QS. Al-‘Alaq: 1</cite>
                        </footer>
                    </blockquote>
                </div>
            </div>

            <!-- 🔐 Tombol Login jika belum login -->
            @guest
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        🔐 Login sebagai Admin / Pengurus
                    </a>
                </div>
            @endguest
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('santriChart').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                label: 'Jumlah Santri',
                data: [{{ $jumlahLaki }}, {{ $jumlahPerempuan }}],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribusi Santri Berdasarkan Jenis Kelamin'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endsection
