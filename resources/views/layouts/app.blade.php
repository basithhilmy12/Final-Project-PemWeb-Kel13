<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Sehat') - Sistem Informasi Klinik</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --klinik-primary: #0d6efd;
            --klinik-secondary: #198754;
            --klinik-accent: #0dcaf0;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
        }
        .navbar-brand .brand-icon {
            color: var(--klinik-accent);
        }
        .nav-link {
            font-weight: 500;
        }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #198754 100%);
            min-height: 420px;
        }
        .section-title {
            font-weight: 700;
            position: relative;
            padding-bottom: 12px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--klinik-primary);
            border-radius: 2px;
        }
        .section-title.text-center::after {
            left: 50%;
            transform: translateX(-50%);
        }
        .doctor-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }
        .doctor-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        footer {
            background: #1a1a2e;
            color: #adb5bd;
        }
        footer a { color: #adb5bd; text-decoration: none; }
        footer a:hover { color: #fff; }
        .sidebar-pasien {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            padding: 20px;
        }
        .sidebar-pasien .nav-link {
            color: #495057;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 4px;
        }
        .sidebar-pasien .nav-link:hover,
        .sidebar-pasien .nav-link.active {
            background: var(--klinik-primary);
            color: #fff;
        }
        .sidebar-pasien .nav-link i {
            width: 20px;
            text-align: center;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-hospital brand-icon"></i>
            Klinik <span class="text-warning">Sehat</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">
                        <i class="bi bi-person-badge"></i> Daftar Dokter
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#berita">
                        <i class="bi bi-newspaper"></i> Berita
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->hasRole('Pasien'))
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                @php $pasien = auth()->user()->pasien; @endphp
                                @if($pasien && $pasien->foto_profil)
                                    <img src="{{ asset('storage/' . $pasien->foto_profil) }}" class="rounded-circle" width="28" height="28" style="object-fit:cover">
                                @else
                                    <i class="bi bi-person-circle fs-5"></i>
                                @endif
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('pasien.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('pasien.reservasi') }}"><i class="bi bi-calendar-plus me-2"></i>Buat Reservasi</a></li>
                                <li><a class="dropdown-item" href="{{ route('pasien.histori') }}"><i class="bi bi-clock-history me-2"></i>Histori</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('filament.admin.pages.dashboard') }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-grid"></i> Panel Admin
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-person-plus"></i> Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGES -->
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<!-- MAIN CONTENT -->
@yield('content')

<!-- FOOTER -->
<footer class="pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold mb-3"><i class="bi bi-hospital text-info me-2"></i>Klinik Sehat</h5>
                <p class="small">Memberikan pelayanan kesehatan terbaik dengan dokter berpengalaman dan fasilitas modern untuk keluarga Indonesia.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-twitter-x fs-5"></i></a>
                    <a href="#"><i class="bi bi-youtube fs-5"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="mb-1"><a href="{{ route('dokter.index') }}">Daftar Dokter</a></li>
                    <li class="mb-1"><a href="{{ route('register') }}">Daftar Pasien</a></li>
                    <li class="mb-1"><a href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="text-white fw-semibold mb-3">Layanan</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><i class="bi bi-dot"></i> Poli Umum</li>
                    <li class="mb-1"><i class="bi bi-dot"></i> Poli Anak</li>
                    <li class="mb-1"><i class="bi bi-dot"></i> Poli Gigi</li>
                    <li class="mb-1"><i class="bi bi-dot"></i> Laboratorium</li>
                    <li class="mb-1"><i class="bi bi-dot"></i> Konsultasi BPJS</li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="text-white fw-semibold mb-3">Kontak</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2 text-info"></i>Jl. Kesehatan No. 1, Jakarta Selatan</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2 text-info"></i>(021) 1234-5678</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2 text-info"></i>info@kliniksehat.id</li>
                    <li class="mb-2"><i class="bi bi-clock me-2 text-info"></i>Senin–Sabtu, 08.00–20.00</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} Klinik Sehat. Hak Cipta Dilindungi. Dibuat untuk Final Project.</p>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
