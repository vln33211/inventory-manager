<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Inventory Manager | Modernisasi Tata Kelola Sarpras</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <style>
        :root {
            --brand-blue: #0A58CA;
            --brand-dark: #0B132B;
            --brand-gray: #4A5568;
            --bg-light: #F8FAFC;
            --bg-gray-section: #F4F7FA;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--brand-dark);
        }

        .text-brand-blue { color: var(--brand-blue); }
        .bg-brand-blue { background-color: var(--brand-blue); }
        .text-brand-gray { color: var(--brand-gray); }
        .bg-gray-section { background-color: var(--bg-gray-section); }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        /* Navbar blur effect */
        .navbar-blur {
            background-color: rgba(25/5, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
        }

        /* Efek Gelombang Lingkaran di Background Hero */
        .hero-bg-circles {
            background-image: radial-gradient(circle at 50% -20%, transparent 30%, rgba(10, 88, 202, 0.03) 31%, rgba(10, 88, 202, 0.03) 32%, transparent 33%),
                              radial-gradient(circle at 50% -20%, transparent 45%, rgba(10, 88, 202, 0.02) 46%, rgba(10, 88, 202, 0.02) 47%, transparent 48%),
                              radial-gradient(circle at 50% -20%, transparent 60%, rgba(10, 88, 202, 0.015) 61%, rgba(10, 88, 202, 0.015) 62%, transparent 63%);
            background-size: 200% 200%;
            background-position: center top;
        }

        .btn-brand {
            background-color: var(--brand-blue);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        .btn-brand:hover {
            background-color: #0846a3;
            color: white;
            box-shadow: 0 8px 20px rgba(10, 88, 202, 0.2);
        }

        .btn-outline-brand {
            border: 1px solid var(--brand-blue);
            color: var(--brand-blue);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        .btn-outline-brand:hover {
            background-color: rgba(10, 88, 202, 0.05);
            color: var(--brand-blue);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-md navbar-light bg-white sticky-top border-b navbar-blur py-3">
        <div class="container border-0">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <span class="material-symbols-outlined text-brand-blue fs-3" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                <span class="fw-bold text-brand-blue tracking-tight mb-0 h5">Inventory Manager</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link text-brand-blue fw-semibold border-bottom border-2 border-primary pb-1" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-brand-gray fw-medium" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-brand-gray fw-medium" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-brand-gray fw-medium" href="#">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex gap-2 mt-3 mt-md-0">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-brand">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-brand">Login Peminjam</a>
                            <a href="{{ route('login') }}" class="btn btn-brand">Portal Admin</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="position-relative pt-5 pb-5 hero-bg-circles overflow-hidden">
            <div class="container py-4">
                <div class="row align-items-center g-5">
                    
                    <div class="col-12 col-lg-6 space-y-4">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-primary bg-opacity-10 border border-primary border-opacity-25 text-brand-blue rounded-pill fw-medium small mb-3">
                            <span class="material-symbols-outlined fs-6">verified</span>
                            Sistem Terintegrasi v2.0
                        </div>
                        
                        <h1 class="display-5 fw-bold text-dark lh-sm mb-3">
                            Modernisasi Tata Kelola <br/>
                            <span class="text-brand-blue">Sarana & Prasarana</span> <br/>
                            Sekolah
                        </h1>
                        
                        <p class="text-brand-gray fs-6 lh-lg mb-4" style="max-w: 550px;">
                            Platform web real-time untuk pelacakan, peminjaman, dan pengembalian aset inventaris sekolah secara efisien. Tingkatkan akuntabilitas aset dalam genggaman Anda.
                        </p>
                        
                        <div class="mb-5">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-brand d-inline-flex align-items-center gap-2">
                                    Masuk ke Dashboard
                                    <span class="material-symbols-outlined small">arrow_forward</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-brand d-inline-flex align-items-center gap-2">
                                    Daftar Sekarang
                                    <span class="material-symbols-outlined small">arrow_forward</span>
                                </a>
                            @endauth
                        </div>
                        
                        <div class="d-flex align-items-center gap-4 pt-4 border-top border-light-subtle" style="max-width: 450px;">
                            <div>
                                <span class="d-block h2 fw-bold text-dark mb-0">500+</span>
                                <span class="small fw-medium text-brand-gray">Aset Terdaftar</span>
                            </div>
                            <div class="vr bg-secondary opacity-25" style="height: 40px;"></div>
                            <div>
                                <span class="d-block h2 fw-bold text-dark mb-0">1.2k</span>
                                <span class="small fw-medium text-brand-gray">Transaksi/Bulan</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-lg-6 position-relative d-flex justify-content-center">
                        <div class="position-absolute w-70 h-70 bg-primary opacity-10 rounded-circle blur-5" style="filter: blur(80px); width: 80%; height: 80%;"></div>
                        
                        <div class="w-100 bg-white border border-light-subtle rounded-4 p-4 shadow-lg position-relative z-1" style="max-width: 500px;">
                            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                                <span class="small fw-bold text-muted">Preview System</span>
                                <div class="d-flex gap-1">
                                    <span class="badge bg-danger p-1 rounded-circle" style="width: 8px; height: 8px;"> </span>
                                    <span class="badge bg-warning p-1 rounded-circle" style="width: 8px; height: 8px;"> </span>
                                    <span class="badge bg-success p-1 rounded-circle" style="width: 8px; height: 8px;"> </span>
                                </div>
                            </div>
                            <div class="bg-light rounded-3 border border-secondary border-dashed d-flex align-items-center justify-center py-5 text-center" style="height: 200px;">
                                <div class="m-auto">
                                    <span class="material-symbols-outlined text-muted display-4 d-block mb-2">dashboard</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

        <section class="py-5 bg-gray-section border-top border-bottom border-light-subtle">
            <div class="container py-5 text-center">
                <div class="mb-5">
                    <h2 class="fw-bold text-dark mb-2">Solusi Cerdas Manajemen Aset</h2>
                    <p class="text-brand-gray mx-auto small" style="max-width: 600px;">Dirancang untuk memenuhi standar operasional pendidikan modern dengan alur kerja yang intuitif.</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <div class="card h-100 p-4 border-0 shadow-sm text-start transition-all">
                            <div class="bg-brand-blue text-white rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 48px; height: 48px;">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">list_alt</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Katalog Real-Time</h5>
                            <p class="small text-brand-gray lh-base mb-0">
                                Akses katalog barang lengkap dengan informasi stok terkini, lokasi penyimpanan, dan status ketersediaan secara instan kapan saja.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-4">
                        <div class="card h-100 p-4 border-0 shadow-sm text-start transition-all">
                            <div class="bg-brand-blue text-white rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 48px; height: 48px;">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">touch_app</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Pengajuan Mandiri</h5>
                            <p class="small text-brand-gray lh-base mb-0">
                                Siswa dan guru dapat mengajukan peminjaman secara mandiri melalui portal web tanpa harus melalui birokrasi manual yang rumit.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-4">
                        <div class="card h-100 p-4 border-0 shadow-sm text-start transition-all">
                            <div class="bg-brand-blue text-white rounded-3 d-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 48px; height: 48px;">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">admin_panel_settings</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Verifikasi Terpusat</h5>
                            <p class="small text-brand-gray lh-base mb-0">
                                Admin memiliki kendali penuh untuk memverifikasi pengajuan, memonitor tenggat pengembalian, dan memeriksa kondisi aset secara detail.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="bg-brand-blue rounded-4 p-4 p-md-5 text-center position-relative overflow-hidden shadow-lg text-white">
                    <div class="position-absolute end-0 top-0 bg-white opacity-5 rounded-4" style="width: 150px; height: 150px; transform: rotate(12deg) translate(20px, -20px);"></div>
                    
                    <div class="position-relative z-3 m-auto" style="max-width: 650px;">
                        <h2 class="fw-bold mb-3">Siap mendigitalisasi aset sekolah Anda?</h2>
                        <p class="text-white-50 small mb-4">
                            Bergabunglah dengan puluhan instansi yang telah meningkatkan efisiensi operasional sarana prasarana.
                        </p>
                        <div class="pt-2">
                            <a href="mailto:support@inv-manager.edu?subject=Konsultasi%20EduStock" class="btn btn-light text-brand-blue fw-bold px-4 py-3 shadow-sm transform active-scale">
                                Konsultasi Gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-section border-top border-light-subtle small text-brand-gray py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-12 col-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-brand-blue fs-4" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                        <span class="fw-bold text-brand-blue mb-0 h6">Inventory Manager</span>
                    </div>
                    <p class="small text-brand-gray lh-relaxed" style="max-width: 300px;">
                        Sistem Informasi Manajemen Peminjaman Barang Sekolah untuk efisiensi pendidikan masa depan.
                    </p>
                </div>
                
                <div class="col-6 col-md-2">
                    <h6 class="fw-bold text-dark small text-uppercase tracking-wider mb-3">Navigasi</h6>
                    <ul class="list-unstyled space-y-2 small">
                        <li class="mb-2"><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Beranda</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Fitur Utama</a></li>
                        <li><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Panduan</a></li>
                    </ul>
                </div>
                
                <div class="col-6 col-md-2">
                    <h6 class="fw-bold text-dark small text-uppercase tracking-wider mb-3">Layanan</h6>
                    <ul class="list-unstyled space-y-2 small">
                        <li class="mb-2"><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Peminjaman</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Pengembalian</a></li>
                        <li><a class="text-decoration-none text-brand-gray hover:text-primary" href="#">Audit Aset</a></li>
                    </ul>
                </div>
                
                <div class="col-12 col-md-4">
                    <h6 class="fw-bold text-dark small text-uppercase tracking-wider mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled small">
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined text-secondary small">mail</span>
                            <a href="mailto:support@inv-manager.edu" class="text-decoration-none text-brand-gray hover:text-primary">support@inv-manager.edu</a>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-secondary small">location_on</span>
                            <span>Labschool High Performance</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="d-flex flex-col flex-md-row justify-content-between align-items-center pt-4 border-top border-secondary border-opacity-10 text-muted gap-3">
                <p class="mb-0 text-center text-md-start">© 2026 Inventory Manager - Ujikom XI RPL. Designed for educational excellence.</p>
                <div class="d-flex gap-3">
                    <a class="text-decoration-none text-muted" href="#">Privacy Policy</a>
                    <a class="text-decoration-none text-muted" href="#">Terms of Service</a>
                    <a class="text-decoration-none text-muted" href="#">Support</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>