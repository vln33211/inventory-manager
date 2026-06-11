@extends('layouts.app')

@section('content')
<div class="container-fluid px-1">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 py-2 px-3 small border-success-subtle mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2.5" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2 px-3 small border-danger-subtle mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close py-2.5" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Dashboard Overview</h1>
            <p class="text-muted text-xs mb-0">Pantau status inventaris dan kelola peminjaman barang sekolah secara real-time.</p>
        </div>
        <a href="{{ route('barang.create') }}" class="btn btn-primary fw-semibold text-xs py-2 px-3 shadow-sm d-flex align-items-center gap-2 rounded-3">
            <i class="bi bi-plus-lg"></i> Tambah Item
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-center justify-content-between bg-white">
                <div>
                    <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Total Barang</span>
                    <h2 class="fw-extrabold text-primary my-1" style="font-size: 32px;">{{ number_format($totalBarang) }}</h2>
                    <span class="text-success fw-semibold small" style="font-size: 11px;"><i class="bi bi-graph-up me-1"></i> +12 item baru minggu ini</span>
                </div>
                <div class="p-3 bg-primary-subtle text-primary rounded-3">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-center justify-content-between bg-white">
                <div>
                    <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Peminjaman Aktif</span>
                    <h2 class="fw-extrabold text-dark my-1" style="font-size: 32px;">{{ number_format($peminjamanAktifCount) }}</h2>
                    <span class="text-muted fw-medium small" style="font-size: 11px;"><i class="bi bi-info-circle me-1"></i> Sedang dalam pemakaian</span>
                </div>
                <div class="p-3 bg-info-subtle text-info-emphasis rounded-3">
                    <i class="bi bi-file-earmark-check fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 d-flex flex-row align-items-center justify-content-between bg-white">
                <div>
                    <span class="text-uppercase text-danger fw-bold tracking-wider" style="font-size: 10px;">Barang Terlambat</span>
                    <h2 class="fw-extrabold text-danger my-1" style="font-size: 32px;">{{ number_format($terlambatCount) }}</h2>
                    <span class="text-danger fw-semibold small" style="font-size: 11px;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Segera tindakan lanjut</span>
                </div>
                <div class="p-3 bg-danger-subtle text-danger rounded-3">
                    <i class="bi bi-calendar-x fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold text-dark mb-0" style="font-size: 15px;">Peminjaman Aktif Saat Ini</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-light border py-1.5 px-2.5 rounded-3 text-secondary text-xs"><i class="bi bi-filter me-1"></i></button>
                <button class="btn btn-sm btn-light border py-1.5 px-2.5 rounded-3 text-secondary text-xs"><i class="bi bi-download"></i></button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Tanggal Pinjam</th>
                        <th class="py-3 px-4">Tanggal Kembali</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanAktif as $pinjam)
                        <tr>
                            <td class="py-3 px-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-size: 11px;">
                                        {{ strtoupper(substr($pinjam->user->name ?? 'U', 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="fw-bold mb-0 text-dark">{{ $pinjam->user->name ?? 'User' }}</p>
                                        <p class="text-muted mb-0" style="font-size: 11px;">{{ $pinjam->user->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-secondary">
                                <i class="bi bi-box-seam me-2"></i>{{ $pinjam->barang->nama_barang ?? 'Barang' }} ({{ $pinjam->jumlah }} Unit)
                            </td>
                            <td class="py-3 px-4 text-muted">{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y, H:i') }}</td>
                            <td class="py-3 px-4 {{ $pinjam->tanggal_kembali_tenggat < now() && $pinjam->status === 'dipinjam' ? 'text-danger fw-bold' : 'text-muted' }}">
                                {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali_tenggat)->format('d M Y') }}
                                @if($pinjam->tanggal_kembali_tenggat < now() && $pinjam->status === 'dipinjam')
                                    <span class="d-block text-xs font-normal text-muted">(Terlambat)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="badge {{ $pinjam->tanggal_kembali_tenggat < now() && $pinjam->status === 'dipinjam' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }} rounded-pill px-2.5 py-1 text-xs">
                                    {{ ucfirst($pinjam->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('peminjaman.kembali', $pinjam->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold rounded-3 px-3 py-1.5" style="font-size: 11px;">
                                        Selesaikan Pengembalian
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada peminjaman aktif saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-muted text-xs">
            <div>
                Menampilkan {{ $peminjamanAktif->firstItem() ?? 0 }}-{{ $peminjamanAktif->lastItem() ?? 0 }} dari {{ $peminjamanAktif->total() }} peminjaman
            </div>
            <div class="d-flex align-items-center gap-1 text-xs">
                {{ $peminjamanAktif->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection