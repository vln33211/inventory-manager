<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Inventory Manager' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column justify-content-between position-relative overflow-hidden">

    <div class="container my-auto py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                <div class="text-center mb-4 d-flex justify-content-center align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-3" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                    <span class="h4 fw-bold text-primary mb-0 tracking-tight">Inventory Manager</span>
                </div>

                <div class="card border-light-subtle shadow-sm bg-white p-4 p-sm-5 rounded-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-3 px-4">
        <div class="container-fluid d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
            <div>© 2026 Inventory Manager Systems. All rights reserved.</div>
            <div class="d-flex gap-3">
                <a href="#" class="text-decoration-none text-muted">Privacy Policy</a>
                <a href="#" class="text-decoration-none text-muted">Terms</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>