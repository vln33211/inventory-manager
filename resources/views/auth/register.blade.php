@extends('layouts.auth')

@section('content')
    <div class="text-center mb-4">
        <h2 class="h5 fw-bold text-dark m-0">Buat Akun Baru</h2>
        <p class="text-muted small mt-1">Silakan isi formulir di bawah untuk bergabung dengan sistem inventaris sekolah kami.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required autofocus class="form-control bg-light py-2 small @error('name') is-invalid @enderror">
            </div>
            @error('name')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Email</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@sekolah.sch.id" required class="form-control bg-light py-2 small @error('email') is-invalid @enderror">
            </div>
            @error('email')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6">
                <label for="password" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text text-muted">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <input type="password" id="password" name="password" placeholder="••••••••" required class="form-control bg-light py-2 small @error('password') is-invalid @enderror">
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-sm-6">
                <label for="password_confirmation" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Konfirmasi</label>
                <div class="input-group">
                    <span class="input-group-text text-muted">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 15.89M9 11l3 3L22 4"/></svg>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required class="form-control bg-light py-2 small">
                </div>
            </div>
        </div>

        <div class="form-check d-flex align-items-start gap-2 mb-4">
            <input type="checkbox" id="terms" required class="form-check-input border-secondary-subtle mt-1">
            <label for="terms" class="form-check-label text-muted small fw-medium user-select-none cursor-pointer">
                Saya menyetujui syarat dan ketentuan penggunaan sistem Inventory Manager.
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 rounded-3 shadow-sm">
            Daftar
        </button>
    </form>

    <hr class="text-black-50 opacity-10 my-4">

    <div class="text-center text-muted small fw-medium">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">Masuk</a>
    </div>
@endsection