@extends('layouts.app')

@section('content')
<div class="d-flex flex-column gap-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Riwayat Peminjaman</h1>
        <p class="text-muted small mb-0">Daftar lengkap aset sarana prasarana sekolah yang telah dikembalikan dan selesai diproses oleh petugas.</p>
    </div>

    <div class="card border-0 rounded-4 shadow-sm overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-dark" style="font-size: 13px;">
                <thead class="table-light text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4">ID Transaksi</th>
                        <th class="py-3 px-4">Peminjam</th>
                        <th class="py-3 px-4">Barang</th>
                        <th class="py-3 px-4">Jumlah</th>
                        <th class="py-3 px-4">Tgl Pinjam</th>
                        <th class="py-3 px-4">Tgl Kembali</th>
                        <th class="py-3 px-4">Kondisi</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider border-light-subtle">
                    @forelse($riwayats as $riwayat)
                        <tr>
                            <td class="py-3 px-4 font-mono text-primary fw-bold">#TRX-{{ str_pad($riwayat->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4 fw-semibold text-dark">{{ $riwayat->user->name ?? 'User' }}</td>
                            <td class="py-3 px-4 text-dark">{{ $riwayat->barang->nama_barang ?? 'Barang' }}</td>
                            <td class="py-3 px-4 text-secondary">{{ $riwayat->jumlah }} Unit</td>
                            <td class="py-3 px-4 text-secondary">{{ \Carbon\Carbon::parse($riwayat->tanggal_pinjam)->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-secondary">{{ \Carbon\Carbon::parse($riwayat->updated_at)->format('d M Y') }}</td>
                            <td class="py-3 px-4 fw-medium text-dark">Sangat Baik</td>
                            <td class="py-3 px-4">
                                <span class="badge bg-success-subtle text-success text-uppercase px-2.5 py-1 rounded-pill" style="font-size: 10px; font-weight: 700;">Selesai</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada riwayat pengembalian barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-md-4">
            <div class="card h-100 bg-primary text-white border-0 shadow-sm rounded-4 p-4">
                <span class="text-uppercase fw-bold tracking-wider opacity-75" style="font-size: 10px;">Total Pengembalian Bulan Ini</span>
                <h3 class="h2 fw-extrabold my-1">{{ count($riwayats) }} Item</h3>
                <p class="mt-2 opacity-90 small mb-0" style="font-size: 11px;">↑ +12% dari bulan lalu</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100 border-light-subtle shadow-sm rounded-4 p-4 bg-white">
                <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Kualitas Aset Pasca-Pinjam</span>
                <h3 class="h2 fw-extrabold text-dark my-1">98.2% Baik</h3>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 98.2%" aria-valuenow="98.2" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100 border-light-subtle shadow-sm rounded-4 p-4 bg-white">
                <span class="text-uppercase text-muted fw-bold tracking-wider" style="font-size: 10px;">Rata-rata Durasi Pinjam</span>
                <h3 class="h2 fw-extrabold text-dark my-1">3.4 Hari</h3>
                <p class="text-muted mt-2 small mb-0" style="font-size: 11px;">Efisiensi sirkulasi aset meningkat teratur</p>
            </div>
        </div>
    </div>
</div>
@endsection