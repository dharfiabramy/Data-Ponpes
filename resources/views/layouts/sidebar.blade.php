<button class="btn btn-sidebar-toggle d-md-none mb-3" type="button"
        data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
    <i class="fa-solid fa-bars me-2"></i> Menu Navigasi
</button>

<div class="collapse d-md-block" id="sidebarMenu">
    <div class="sidebar-card shadow-sm mb-4">

        {{-- HEADER --}}
        <div class="sidebar-header">
            <h3 class="sidebar-title">MENU UTAMA</h3>
        </div>

        {{-- PROFIL DAYAH --}}
        <div class="sidebar-body text-center">
            <div class="logo-container mb-3">
                <img src="{{ asset('Logo-pondok.jpg') }}" class="sidebar-logo" alt="Logo Pondok">
            </div>
            <h5 class="pondok-name">Pondok Pesantren</h5>
            <h6 class="pondok-subname">Darul Ulum</h6>
            <p class="pondok-address">
                Gampong Bayu, Kec. Kutamakmur<br>
                Kab. Aceh Utara
            </p>
        </div>

        {{-- MENU --}}
        <ul class="sidebar-menu">

            {{-- ===================== --}}
            {{-- MENU UMUM --}}
            {{-- ===================== --}}
            @auth
            <li class="menu-item {{ Request::is('*dashboard*') ? 'active' : '' }}">
                <a href="{{ 
                    auth()->user()->role === 'admin' ? route('admin.dashboard') :
                    (auth()->user()->role === 'santri' ? route('santri.dashboard') :
                    route('pengunjung.dashboard'))
                }}" class="menu-link">
                    <i class="fa-solid fa-house menu-icon"></i>
                    <span class="menu-text">Beranda</span>
                </a>
            </li>
            @endauth

            <li class="menu-item {{ Route::is('galeri.index') ? 'active' : '' }}">
                <a href="{{ route('galeri.index') }}" class="menu-link">
                    <i class="fa-solid fa-images menu-icon"></i>
                    <span class="menu-text">Galeri Dayah</span>
                </a>
            </li>

            {{-- ===================== --}}
            {{-- ADMIN ONLY --}}
            {{-- ===================== --}}
            @auth
            @if(auth()->user()->role === 'admin')

            <li class="menu-item {{ Route::is('admin.biografi.*') ? 'active' : '' }}">
                <a href="{{ route('admin.biografi.index') }}" class="menu-link">
                    <i class="fa-solid fa-book-open menu-icon"></i>
                    <span class="menu-text">Biografi Dayah</span>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.sistem.index') ? 'active' : '' }}">
                <a href="{{ route('admin.sistem.index') }}" class="menu-link">
                    <i class="fa-solid fa-book menu-icon"></i>
                    <span class="menu-text">Sistem Belajar</span>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.pimpinan*') ? 'active' : '' }}">
                <a href="{{ route('admin.pimpinan.index') }}" class="menu-link">
                    <i class="fa-solid fa-user-tie menu-icon"></i>
                    <span class="menu-text">Pimpinan</span>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.santri*') ? 'active' : '' }}">
                <a href="{{ route('admin.santri.index') }}" class="menu-link">
                    <i class="fa-solid fa-users menu-icon"></i>
                    <span class="menu-text">Data Santri</span>
                </a>
            </li>

            <li class="menu-item {{ Route::is('admin.guru*') ? 'active' : '' }}">
                <a href="{{ route('admin.guru.index') }}" class="menu-link">
                    <i class="fa-solid fa-chalkboard-teacher menu-icon"></i>
                    <span class="menu-text">Data Guru</span>
                </a>
            </li>

            @endif
            @endauth

            {{-- ===================== --}}
            {{-- SANTRI --}}
            {{-- ===================== --}}
            @auth
            @if(auth()->user()->role === 'santri')
            <li class="menu-item {{ Route::is('santri.dashboard') ? 'active' : '' }}">
                <a href="{{ route('santri.dashboard') }}" class="menu-link">
                    <i class="fa-solid fa-user-graduate menu-icon"></i>
                    <span class="menu-text">Dashboard Santri</span>
                </a>
            </li>
            @endif
            @endauth

            {{-- ===================== --}}
            {{-- PENGUNJUNG --}}
            {{-- ===================== --}}
            @auth
            @if(auth()->user()->role === 'pengunjung')
            <li class="menu-item {{ Route::is('pengunjung.dashboard') ? 'active' : '' }}">
                <a href="{{ route('pengunjung.dashboard') }}" class="menu-link">
                    <i class="fa-solid fa-user menu-icon"></i>
                    <span class="menu-text">Dashboard Pengunjung</span>
                </a>
            </li>
            @endif
            @endauth

            {{-- ===================== --}}
            {{-- LOGOUT --}}
            {{-- ===================== --}}
            @auth
            <li class="menu-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="menu-link w-100 text-start bg-transparent border-0">
                        <i class="fa-solid fa-right-from-bracket menu-icon"></i>
                        <span class="menu-text">Logout</span>
                    </button>
                </form>
            </li>
            @endauth

        </ul>
    </div>
</div>

{{-- ===================== --}}
{{-- STYLE --}}
{{-- ===================== --}}
<style>
.sidebar-card {
    border-radius: 14px;
    overflow: hidden;
    border: none;
    background: #fff;
}

.sidebar-header {
    background-color: #198754;
    color: #fff;
    padding: 15px;
    text-align: center;
}

.sidebar-title {
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: 1px;
}

.sidebar-body {
    padding: 20px 15px;
    background-color: #f8f9fa;
}

.logo-container {
    margin: 0 auto 15px;
    width: 90px;
    height: 90px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #198754;
    padding: 5px;
    background: white;
}

.sidebar-logo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.pondok-name {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.pondok-subname {
    font-size: 0.95rem;
    color: #198754;
    font-weight: 600;
    margin-bottom: 8px;
}

.pondok-address {
    font-size: 0.8rem;
    color: #666;
    margin-bottom: 0;
    line-height: 1.4;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu-item {
    border-bottom: 1px solid #eee;
}

.menu-item:last-child {
    border-bottom: none;
}

.menu-item:hover {
    background-color: rgba(25, 135, 84, 0.06);
}

.menu-item.active {
    background-color: rgba(25, 135, 84, 0.12);
}

.menu-item.active .menu-link {
    color: #198754;
    font-weight: 600;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #333;
    text-decoration: none;
    transition: all 0.2s ease;
}

.menu-link:hover {
    color: #198754;
}

.menu-icon {
    width: 24px;
    text-align: center;
    margin-right: 12px;
    color: #198754;
    font-size: 1rem;
}

.menu-text {
    font-size: 0.9rem;
}

.btn-sidebar-toggle {
    background-color: #198754;
    color: white;
    width: 100%;
    padding: 10px;
    font-size: 0.9rem;
    border-radius: 8px;
}

@media (max-width: 767.98px) {
    .sidebar-card {
        border-radius: 0;
    }
}
</style>
