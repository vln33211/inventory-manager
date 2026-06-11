@extends('layouts.auth')

@section('content')
    <div class="text-center mb-4">
        <h2 class="h5 fw-bold text-dark m-0">Selamat Datang Kembali</h2>
        <p class="text-muted small mt-1">Silakan masuk untuk mengelola inventaris sekolah Anda</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success py-2 px-3 small border-success-subtle mb-4" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.05em;">Email atau Username</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sekolah.sch.id" required autofocus class="form-control bg-light py-2 small @error('email') is-invalid @enderror">
            </div>
            @error('email')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label text-muted text-uppercase fw-bold m-0" style="font-size: 11px;">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none text-primary fw-semibold" style="font-size: 11px;">Lupa Kata Sandi?</a>
                @endif
            </div>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <input type="password" id="password" name="password" placeholder="••••••••" required class="form-control bg-light py-2 small @error('password') is-invalid @enderror">
                <span class="input-group-text input-group-text-end text-muted" id="togglePassword">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </span>
            </div>
            @error('password')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" id="remember_me" name="remember" class="form-check-input border-secondary-subtle">
            <label for="remember_me" class="form-check-label text-muted small fw-medium user-select-none cursor-pointer">Ingat Saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 rounded-3 shadow-sm">
            Masuk
        </button>
    </form>

    <hr class="text-black-50 opacity-10 my-4">

    <div class="text-center text-muted small fw-medium">
        Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-bold">Daftar di sini</a>
    </div>
@endsection

@push('scripts')
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    </script>
@endpush