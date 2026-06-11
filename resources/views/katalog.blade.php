@extends('layouts.app')

@section('topbar_actions')
    <div class="d-flex align-items-center gap-3">
        <div class="dropdown d-none d-md-block">
            <span class="text-muted text-xs fw-medium me-1">Kategori:</span>
            <button class="btn btn-link text-decoration-none text-primary fw-bold text-xs p-0 d-flex align-items-center gap-1 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Semua Barang
            </button>
            <ul class="dropdown-menu border-0 shadow-sm rounded-3 text-sm">
                <li><a class="dropdown-item" href="#">Semua Barang</a></li>
                <li><a class="dropdown-item" href="#">Elektronik</a></li>
                <li><a class="dropdown-item" href="#">Olahraga</a></li>
                <li><a class="dropdown-item" href="#">Laboratorium</a></li>
            </ul>
        </div>
        <button class="btn text-dark position-relative p-1"><i class="bi bi-bell fw-bold fs-5"></i><span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"><span class="visually-hidden">New alerts</span></span></button>
        <button class="btn text-dark p-1 me-2"><i class="bi bi-question-circle fw-bold fs-5"></i></button>
        <div class="vr text-muted opacity-25" style="height: 25px;"></div>
        @hasrole('admin')
        <a href="{{ route('barang.create') }}" class="btn btn-primary fw-semibold text-xs py-2 px-3 shadow-sm d-flex align-items-center gap-2 rounded-3" style="background-color: #0d6efd;">
            <i class="bi bi-plus"></i> Tambah Item
        </a>
        @endhasrole
    </div>
@endsection

@section('content')
<div class="d-flex flex-column gap-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Katalog Barang</h1>
        <p class="text-muted small mb-0">Kelola dan pinjam perlengkapan pendidikan sekolah secara efisien.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 py-2 px-3 small border-success-subtle mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2.5" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2 px-3 small border-danger-subtle mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close py-2.5" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($barangs as $barang)
            @php
                // Menentukan gambar acak/dummy berdasarkan nama barang untuk visual preview
                $nama = strtolower($barang->nama_barang);
                $imgUrl = "https://images.unsplash.com/photo-1588508065123-287b28e013da?auto=format&fit=crop&w=500&q=80"; // Default box
                if (str_contains($nama, 'kamera') || str_contains($nama, 'dslr')) {
                    $imgUrl = "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=500&q=80";
                } elseif (str_contains($nama, 'proyektor') || str_contains($nama, 'epson')) {
                    $imgUrl = "https://images.unsplash.com/photo-1589492477829-5e65395b66cb?auto=format&fit=crop&w=500&q=80";
                } elseif (str_contains($nama, 'bola') || str_contains($nama, 'basket')) {
                    $imgUrl = "https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=500&q=80";
                } elseif (str_contains($nama, 'mikroskop')) {
                    $imgUrl = "https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=500&q=80";
                } elseif (str_contains($nama, 'keyboard') || str_contains($nama, 'yamaha')) {
                    $imgUrl = "https://images.unsplash.com/photo-1552422535-c45813c61732?auto=format&fit=crop&w=500&q=80";
                } elseif (str_contains($nama, 'laptop') || str_contains($nama, 'dell')) {
                    $imgUrl = "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=500&q=80";
                }
            @endphp
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white d-flex flex-column justify-content-between">
                    <div class="position-relative w-100 overflow-hidden" style="aspect-ratio: 4/3;">
                        <img src="{{ $imgUrl }}" class="w-100 h-100 object-fit-cover" alt="{{ $barang->nama_barang }}">
                        <span class="position-absolute top-0 end-0 m-3 badge {{ $barang->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1.5 text-uppercase fw-bold shadow-sm" style="font-size: 10px; border-radius: 20px;">
                            {{ $barang->stock > 0 ? 'TERSEDIA' : 'HABIS' }}
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between text-muted fw-bold mb-3" style="font-size: 11px;">
                                <span class="bg-primary-subtle text-primary px-2 py-1 rounded text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">{{ $barang->kategori->nama_kategori ?? 'ASET' }}</span>
                                <span class="text-dark fw-bold" style="font-size: 12px;">Stok: {{ $barang->stock }}</span>
                            </div>
                            <h3 class="fw-bold text-dark mt-2 mb-0" style="font-size: 16px; line-height: 1.4;" title="{{ $barang->nama_barang }}">{{ $barang->nama_barang }}</h3>
                        </div>
                        @hasrole('admin')
                            <div class="d-flex gap-2 mt-4">
                                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning w-50 fw-semibold py-2 rounded-3 shadow-sm text-white" style="font-size: 13px;">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="w-50" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100 fw-semibold py-2 rounded-3 shadow-sm" style="font-size: 13px;">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @else
                            @if($barang->stock > 0)
                                <button type="button" class="btn btn-primary w-100 mt-4 fw-semibold py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#borrowModal{{ $barang->id }}" style="background-color: #0d6efd;">
                                    Pinjam Barang
                                </button>
                            @else
                                <button disabled class="btn btn-light border w-100 mt-4 fw-semibold py-2 rounded-3 text-secondary" style="background-color: #f1f5f9;">
                                    Stok Kosong
                                </button>
                            @endif
                        @endhasrole
                    </div>
                </div>
            </div>

            <!-- Modal Peminjaman -->
            @if($barang->stock > 0)
                <div class="modal fade" id="borrowModal{{ $barang->id }}" tabindex="-1" aria-labelledby="borrowModalLabel{{ $barang->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header border-bottom px-4">
                                <h5 class="modal-title fw-bold" id="borrowModalLabel{{ $barang->id }}">Form Peminjaman</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('peminjaman.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="barang_id" value="{{ $barang->id }}">
                                
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold text-uppercase mb-1">Nama Barang</label>
                                        <input type="text" class="form-control bg-light border-0 py-2" value="{{ $barang->nama_barang }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jumlah{{ $barang->id }}" class="form-label text-muted small fw-bold text-uppercase mb-1">Jumlah Pinjam (Max: {{ $barang->stock }})</label>
                                        <input type="number" id="jumlah{{ $barang->id }}" name="jumlah" class="form-control py-2" required min="1" max="{{ $barang->stock }}" value="1">
                                    </div>
                                    <div class="mb-0">
                                        <label for="tanggal_kembali_tenggat{{ $barang->id }}" class="form-label text-muted small fw-bold text-uppercase mb-1">Tanggal Rencana Kembali</label>
                                        <input type="date" id="tanggal_kembali_tenggat{{ $barang->id }}" name="tanggal_kembali_tenggat" class="form-control py-2" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    </div>
                                </div>
                                <div class="modal-footer border-top p-3 d-flex gap-2">
                                    <button type="button" class="btn btn-light border flex-grow-1 py-2 fw-semibold rounded-3 text-xs" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold rounded-3 text-xs shadow-sm">Kirim Permintaan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12 text-center py-5 text-muted">
                Tidak ada barang terdaftar dalam katalog.
            </div>
        @endforelse
    </div>
</div>
@endsection