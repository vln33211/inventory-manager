<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory Manager - Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #334155;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* SIDEBAR FIXED DI KIRI */
        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030; /* Di atas elemen konten */
        }

        /* PEMBUNGKUS UTAMA (Menggeser konten agar tidak tertutup sidebar) */
        .main-wrapper {
            margin-left: 260px; /* Sesuai dengan lebar sidebar agar tidak terpotong */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR FIXED/STICKY DI ATAS MAIN WRAPPER */
        .topbar {
            height: 70px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* AREA KONTEN UTAMA */
        .content-body {
            padding: 1.5rem;
            flex-grow: 1;
        }

        /* Kelas Tambahan Pembantu */
        .sidebar .nav-link {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f5f9;
            color: #0d6efd;
        }
        .sidebar .nav-link.active {
            background-color: #e0f2fe;
            color: #0284c7;
            font-weight: 600;
        }
        .fw-extrabold { font-weight: 800; }
        .text-xs { font-size: 11px; }
        .bg-light-custom { background-color: #f8fafc; }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column justify-content-between p-3">
        <div>
            <div class="px-3 py-3 mb-4">
                <h5 class="fw-bold text-primary mb-0">Inventory Manager</h5>
                <span class="text-muted text-xs">{{ auth()->check() && auth()->user()->roles->count() > 0 ? ucfirst(auth()->user()->roles->first()->name) : 'Pengguna' }}</span>
            </div>

            @hasrole('admin')
                @include('partials.sidebar-admin')
            @endhasrole

            @hasrole('user')
                @include('partials.sidebar-user')
            @endhasrole
        </div>

        <div class="px-2 pb-3">
            <a href="{{ route('katalog') }}" class="btn btn-primary w-100 fw-semibold mb-3 py-2.5 rounded-3 shadow-sm text-xs" style="background-color: #0d6efd; border-color: #0d6efd;"><i class="bi bi-plus me-2"></i>Pinjam Barang</a>
            <nav class="nav flex-column mb-4">
                <a class="nav-link" href="#"><i class="bi bi-gear"></i> Pengaturan</a>
                <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-none">@csrf</form>
                <a class="nav-link" style="color: #64748b;" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </a>
            </nav>

            <div class="d-flex align-items-center gap-3 px-2">
                <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center text-white fw-bold overflow-hidden" style="width: 40px; height: 40px;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}&background=random" alt="Avatar" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div>
                    <p class="mb-0 fw-bold text-dark text-xs" style="font-size: 12px;">{{ auth()->user()->name ?? 'Admin System' }}</p>
                    <p class="mb-0 text-muted" style="font-size: 10px;">{{ auth()->user()->email ?? 'admin@school.id' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="main-wrapper">
        
        <div class="topbar">
            <div class="position-relative" style="width: 320px;">
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control bg-light-custom border-0 ps-5 py-2 text-xs rounded-3" placeholder="Cari barang atau nomor seri...">
            </div>

            <div class="d-flex align-items-center gap-3">
                @yield('topbar_actions')
            </div>
        </div>

        <div class="content-body">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>