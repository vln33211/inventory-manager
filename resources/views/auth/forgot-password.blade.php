@extends('layouts.auth')

@section('content')
<div class="text-center mb-4">
    <h2 class="h5 fw-bold text-dark m-0">Lupa Kata Sandi?</h2>
    <p class="text-muted small mt-1.5">Masukkan alamat email Anda dan kami akan mengirimkan tautan pemulihan kata sandi baru.</p>
</div>

@if (session('status'))
    <div class="alert alert-success py-2 px-3 small border-success-subtle mb-4" role="alert">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    
    <div class="mb-4">
        <label for="email" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; tracking-width: 0.05em;">Email Terdaftar</label>
        <div class="input-group">
            <span class="input-group-text text-muted">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required autofocus class="form-control bg-light py-2 text-sm @error('email') is-invalid @enderror">
        </div>
        @error('email')
            <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 rounded-3 shadow-sm">
        Kirim Tautan Pemulihan
    </button>
</form>

<hr class="text-black-50 opacity-10 my-4">

<div class="text-center small">
    <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">Kembali ke Halaman Masuk</a>
</div>
@endsection