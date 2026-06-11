@extends('layouts.auth')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-2 text-center">Area Sangat Aman</h2>
    <p class="text-muted small text-center lh-base mb-4">
        Ini adalah area aplikasi terproteksi. Silakan konfirmasi kata sandi Anda saat ini sebelum melanjutkan tindakan.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="w-100">
        @csrf

        <div class="mb-3 w-100">
            <label for="password" class="form-label text-muted text-uppercase fw-bold mb-1" style="font-size: 11px;">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text text-muted">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25z"></path>
                    </svg>
                </span>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi Anda" required class="form-control bg-light py-2 small @error('password') is-invalid @enderror">
                <span class="input-group-text input-group-text-end text-muted" id="togglePassword">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </span>
            </div>
            @error('password')
                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
            Konfirmasi Akses
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"></path>
            </svg>
        </button>
    </form>

    @if (Route::has('password.request'))
        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="text-decoration-none text-primary fw-semibold small">
                Lupa kata sandi?
            </a>
        </div>
    @endif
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