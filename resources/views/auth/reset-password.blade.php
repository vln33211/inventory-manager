@extends('layouts.auth')

@section('content')
    <div class="text-center mb-4">
        <h2 class="h5 fw-bold text-dark m-0">Perbarui Kata Sandi</h2>
        <p class="text-muted small mt-1">Silakan masukkan token dan kata sandi baru Anda di bawah ini.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Email Anda</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" required autofocus class="form-control bg-light py-2 small @error('email') is-invalid @enderror">
            </div>
            @error('email')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Kata Sandi Baru</label>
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

        <div class="mb-4">
            <label for="password_confirmation" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Konfirmasi Kata Sandi Baru</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 15.89M9 11l3 3L22 4"/></svg>
                </span>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required class="form-control bg-light py-2 small">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 rounded-3 shadow-sm">
            Atur Ulang Kata Sandi
        </button>
    </form>
@endsection