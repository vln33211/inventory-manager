{{-- Sidebar Navigasi Khusus Admin --}}
<nav class="nav flex-column px-2">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard Admin
    </a>
    <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}">
        <i class="bi bi-box-seam"></i> Katalog Barang
    </a>
    <a class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}">
        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
    </a>

    <hr class="my-2 text-muted">
    <span class="text-uppercase text-muted fw-bold px-3 mb-2" style="font-size: 9px; letter-spacing: 1px;">Manajemen</span>

    <a class="nav-link {{ request()->routeIs('barang.create') ? 'active' : '' }}" href="{{ route('barang.create') }}">
        <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>
</nav>
