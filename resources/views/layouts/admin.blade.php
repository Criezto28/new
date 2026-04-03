<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - UKK</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand">Admin UKK</span>

        <a class="nav-link text-white" href="{{ route('logout') }}">
            Sign out <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row mt-5 pt-3">

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-white">
            <ul class="nav flex-column pt-3">

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin">
                        <i class="bi bi-house-door me-2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/kategori*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/kategori">
                        <i class="bi bi-tags me-2"></i> Kategori Alat
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/alat*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/alat">
                        <i class="bi bi-tools me-2"></i> Data Alat
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/manageuser*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/manageuser">
                        <i class="bi bi-people me-2"></i> Manajemen User
                    </a>
                </li>
            </ul>

            <h6 class="px-3 mt-3 text-muted">Laporan</h6>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/peminjaman*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/peminjaman">
                        <i class="bi bi-file-earmark-text me-2"></i> Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/pengembalian*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/pengembalian">
                        <i class="bi bi-file-earmark-text me-2"></i> Pengembalian
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/log_aktivitas*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/admin/log_aktivitas">
                        <i class="bi bi-file-earmark-text me-2"></i> Log Aktivitas
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-3">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>