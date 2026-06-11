@extends('layouts.app')

@section('content')
<div class="container-fluid px-1">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 py-2 px-3 small border-success-subtle mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2.5" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Dashboard Peminjam</h1>
            <p class="text-muted text-xs mb-0">Selamat Datang, {{ Auth::user()->name }}!</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-primary fw-semibold text-xs py-2 px-3 shadow-sm d-flex align-items-center gap-2 rounded-3">
            <i class="bi bi-box-seam"></i> Pinjam Barang
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-center justify-content-between bg-white">
                <div>
                    <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Barang Sedang Dipinjam</span>
                    <h2 class="fw-extrabold text-primary my-1" style="font-size: 32px;">{{ number_format($peminjamanAktifCount) }}</h2>
                    <span class="text-muted fw-medium small" style="font-size: 11px;"><i class="bi bi-info-circle me-1"></i> Saat ini</span>
                </div>
                <div class="p-3 bg-primary-subtle text-primary rounded-3">
                    <i class="bi bi-handbag fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-center justify-content-between bg-white">
                <div>
                    <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Riwayat Selesai</span>
                    <h2 class="fw-extrabold text-success my-1" style="font-size: 32px;">{{ number_format($riwayatSelesaiCount) }}</h2>
                    <span class="text-muted fw-medium small" style="font-size: 11px;"><i class="bi bi-check-circle me-1"></i> Total peminjaman</span>
                </div>
                <div class="p-3 bg-success-subtle text-success rounded-3">
                    <i class="bi bi-clock-history fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
