<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'IllustrArt Studio - Platform Komisi Seni Digital')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Navbar */
        .navbar-custom {
            background: linear-gradient(45deg, #e84393, #8e44ad);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .navbar-custom .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }
        .navbar-custom .nav-link {
            color: #fff !important;
            transition: all 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            color: #ffd6f3 !important;
        }


        /* Hero Section */
        .hero-section {
            background: linear-gradient(to right, #e84393, #8e44ad);
            color: white;
            padding: 100px 0;
            text-align: center;
            min-height: calc(100vh - 56px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-section .lead {
            font-size: 1.5rem;
            margin-bottom: 40px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-section .btn {
            font-size: 1.2rem;
            padding: 15px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .hero-section .btn-light {
            background-color: white;
            color: #e84393;
            border: 2px solid white;
        }

        .hero-section .btn-light:hover {
            background-color: transparent;
            color: white;
            border-color: white;
        }

        .hero-section .btn-outline-light {
            color: white;
            border: 2px solid white;
        }

        .hero-section .btn-outline-light:hover {
            background-color: white;
            color: #8e44ad;
        }

        /* Layout body */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .container.mt-4 {
            flex-grow: 1;
        }
    </style>

    <!-- Font Parisienne -->
    <link href="https://fonts.googleapis.com/css2?family=Parisienne&display=swap" rel="stylesheet">

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/dashboard') }}">IllustrArt Studio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Menu Transaksi -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuTransaksi" data-bs-toggle="dropdown">
                            Transaksi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('commissions.index') }}">Pesanan Komisi</a></li>
                            <li><a class="dropdown-item" href="{{ route('revisions.index') }}">Status Revisi</a></li>
                            <li><a class="dropdown-item" href="{{ route('archives.index') }}">Arsip Komisi</a></li>
                            <li><a class="dropdown-item" href="{{ route('payments.index') }}">Riwayat Pembayaran</a></li>
                            <li><a class="dropdown-item" href="{{ route('cashbank.index') }}">Kas & Pembayaran</a></li>
                        </ul>
                    </li>

                    <!-- Menu Data Master -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuMaster" data-bs-toggle="dropdown">
                            Data Master
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('artists.index') }}">Artist / Ilustrator</a></li>
                            <li><a class="dropdown-item" href="{{ route('artstyles.index') }}">ArtStyle</a></li>
                            <li><a class="dropdown-item" href="{{ route('paymentmethods.index') }}">Metode Pembayaran</a></li>
                        </ul>
                    </li>

                    <!-- Menu Pengaturan -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuPengaturan" data-bs-toggle="dropdown">
                            Pengaturan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Manajemen User</a></li>
                            <li>
                                <form action="{{ route('transaksi.reset') }}" method="POST" onsubmit="return confirm('Yakin ingin mengosongkan semua data transaksi? Semua data akan dihapus permanen!')">
                                    @csrf
                                    <button class="btn btn-danger w-100" type="submit">
                                        Kosongkan
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>

                <!-- User Info -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name ?? 'Guest' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container-fluid p-0">
        @yield('content')

        @if (!trim($__env->yieldContent('content')))
            <section class="hero-section">
                <div class="container">
                    <h1 class="animate__animated animate__fadeInDown">IllustrArt Studio</h1>
                    <p class="lead animate__animated animate__fadeInUp">
                        Kelola semua proyek komisi seni digital Anda dengan mudah, akurat, dan penuh inspirasi.
                    </p>
                    <div class="mt-4 animate__animated animate__fadeInUp animate__delay-1s">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light me-3">
                                <i class="bi bi-speedometer2 me-2"></i> Pergi ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light me-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light">
                                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </section>
        @endif
    </div>

    <!-- Flash Messages -->
    <div class="container mt-4">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @stack('scripts')
</body>
</html>
