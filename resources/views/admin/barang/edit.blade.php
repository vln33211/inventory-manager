@extends('layouts.app')

@section('content')
<div class="container-fluid px-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Edit Item</h1>
            <p class="text-muted text-xs mb-0">Perbarui data barang inventaris di sistem sekolah.</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-sm btn-light border py-2 px-3 rounded-3 text-secondary text-xs">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden" style="max-width: 600px;">
        <div class="card-body p-4 p-sm-5">
            <form method="POST" action="{{ route('barang.update', $barang->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_barang" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Nama Barang</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang..." required class="form-control bg-light py-2 text-sm border-start-0 @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $barang->nama_barang) }}">
                    </div>
                    @error('nama_barang')
                        <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="stock" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Jumlah Stok</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0">
                            <i class="bi bi-boxes"></i>
                        </span>
                        <input type="number" id="stock" name="stock" placeholder="Masukkan jumlah stok awal..." required min="0" class="form-control bg-light py-2 text-sm border-start-0 @error('stock') is-invalid @enderror" value="{{ old('stock', $barang->stock) }}">
                    </div>
                    @error('stock')
                        <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 rounded-3 shadow-sm text-sm">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
