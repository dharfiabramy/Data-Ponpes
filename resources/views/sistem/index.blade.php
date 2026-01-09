@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Sistem Belajar Dayah Darul Ulum</h2>
        <p class="text-muted">Berlandaskan Ahlussunnah Wal Jama'ah Mazhab Syafi’i</p>
        <hr>
    </div>

    {{-- Jenjang Pendidikan --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-success mb-3">📚 Jenjang Pendidikan</h4>
            <ul>
                <li>Ula (Dasar) — Pengenalan kitab kuning dan dasar tauhid</li>
                <li>Wustha (Menengah) — Pendalaman fiqh, nahwu & sharaf</li>
                <li>‘Ulya (Tinggi) — Kajian kitab besar, tasawuf dan tafsir</li>
            </ul>
        </div>
    </div>

    {{-- Jadwal Harian --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-success mb-3">🕰 Jadwal Harian Santri</h4>

            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>Waktu</th>
                        <th>Kegiatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>03.30</td><td>Qiyamul Lail & Shalat Subuh</td></tr>
                    <tr><td>05.00</td><td>Pengajian Kitab</td></tr>
                    <tr><td>07.00</td><td>Sekolah formal/Madrasah</td></tr>
                    <tr><td>12.00</td><td>Dzuhur & Kajian</td></tr>
                    <tr><td>14.00</td><td>Tahfidz / Tahsin</td></tr>
                    <tr><td>16.00</td><td>Ekstrakurikuler (bola, silat, dll)</td></tr>
                    <tr><td>18.00</td><td>Pengajian setelah Maghrib</td></tr>
                    <tr><td>20.00</td><td>Halaqah / Diskusi kitab</td></tr>
                    <tr><td>22.00</td><td>Istirahat</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kurikulum --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-success mb-3">📖 Kurikulum Utama</h4>
            <ul>
                <li>Tauhid & Aqidah</li>
                <li>Fiqh Mazhab Syafi’i</li>
                <li>Tasawuf & Akhlak</li>
                <li>Tafsir Al-Qur’an</li>
                <li>Hadits</li>
                <li>Nahwu & Sharaf</li>
                <li>Kitab Kuning</li>
                <li>Bahasa Arab</li>
            </ul>
        </div>
    </div>

    {{-- Program Unggulan --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-success mb-3">🌟 Program Unggulan</h4>
            <ul>
                <li>Tahfidz Al-Qur’an</li>
                <li>Pelatihan Imam dan Khatib</li>
                <li>Dakwah & Pidato Bahasa Arab</li>
                <li>Halaqah Kajian Kitab</li>
                <li>Khitam (Wisuda Dayah)</li>
            </ul>
        </div>
    </div>

    {{-- Outcome --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-success mb-3">🎓 Capaian Lulusan</h4>
            <p>Lulusan dari Dayah Darul Ulum diharapkan:</p>
            <ul>
                <li>memahami kitab kuning secara mendalam</li>
                <li>berakhlakul karimah</li>
                <li>mampu menjadi imam & khatib</li>
                <li>berdakwah pada masyarakat</li>
                <li>memiliki dasar ilmu syar’i yang kuat</li>
            </ul>
        </div>
    </div>

</div>
@endsection
