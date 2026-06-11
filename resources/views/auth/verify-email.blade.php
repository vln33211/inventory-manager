@extends('layouts.auth')

@section('content')
<div class="d-flex justify-content-center mb-4">
    <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width: 56px; height: 56px;">
        <svg style="width: 28px; height: 28px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"></path>
        </svg>
    </div>
</div>

<h2 class="h4 fw-bold text-dark mb-2 text-center">Verifikasi Email Anda</h2>
<p class="text-muted small text-center lh-base mb-4">
    Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke inbox Anda.
</p>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success border-success-subtle py-2.5 px-3 d-flex align-items-center gap-2 mb-4 small" role="alert">
        <svg class="text-success flex-shrink-0" style="width: 18px; height: 18px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path>
        </svg>
        <div class="fw-medium">Tautan verifikasi baru telah dikirim ke alamat email Anda.</div>
    </div>
@endif

<div class="d-flex flex-column flex-sm-row align-items-center gap-3 mt-2 w-100">
    
    <form method="POST" action="{{ route('verification.send') }}" class="w-100 flex-grow-1">
        @csrf
        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 px-3 small d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3">
            <svg style="width: 16px; height: 16px; transform: rotate(45deg);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"></path>
            </svg>
            Kirim Ulang Email Verifikasi
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="w-100 w-sm-auto">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100 fw-semibold py-2.5 px-3 small d-flex align-items-center justify-content-center gap-2 rounded-3">
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"></path>
            </svg>
            Logout
        </button>
    </form>
</div>

<div class="d-flex justify-content-center mt-4 opacity-25">
    <div style="width: 96px;">
        <svg viewBox="0 0 100 100" class="text-secondary stroke-current" fill="none" stroke-width="1">
            <rect x="10" y="20" width="80" height="60" rx="5" />
            <line x1="20" y1="40" x2="80" y2="40" />
            <line x1="30" y1="55" x2="70" y2="55" />
        </svg>
    </div>
</div>
@endsection