{{-- Sidebar Navigasi Khusus User/Siswa --}}
<nav class="nav flex-column px-2">
    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-person-fill"></i> Dashboard Saya
    </a>
    <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}">
        <i class="bi bi-box-seam"></i> Katalog Barang
    </a>
    <a class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}">
        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
    </a>
</nav>
