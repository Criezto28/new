<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjam Dashboard') - UKK</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<!-- Navbar (SAMAKAN dengan admin) -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand">Peminjam UKK</span>

        <a class="nav-link text-white" href="{{ route('logout') }}">
            Sign out <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row mt-5 pt-3">

        <!-- Sidebar (SAMAKAN struktur dengan admin) -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-white">
            <ul class="nav flex-column pt-3">

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('peminjam') ? 'fw-bold bg-light' : 'text-dark' }}" href="/peminjam">
                        <i class="bi bi-house-door me-2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('peminjam/daftaralat*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/peminjam/daftaralat">
                        <i class="bi bi-tools me-2"></i> Daftar Alat
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('peminjam/pinjam*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/peminjam/pinjam">
                        <i class="bi bi-file-earmark-text me-2"></i> Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('peminjam/pinjaman*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/peminjam/pinjaman">
                        <i class="bi bi-journal-text me-2"></i> Daftar Pinjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('peminjam/pengembalian*') ? 'fw-bold bg-light' : 'text-dark' }}" href="/peminjam/pengembalian">
                        <i class="bi bi-arrow-return-left me-2"></i> Pengembalian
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