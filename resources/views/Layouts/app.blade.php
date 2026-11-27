<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aplikasi Peminjaman Alat | SIPINJAM</title>
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #f6fafd 0%, #eef2f8 100%);
            color: #1e293b;
            line-height: 1.5;
            min-height: 100vh;
            position: relative;
        }

        /* Pola background halus (opsional) */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(#cbd5e1 0.8px, transparent 0.8px);
            background-size: 24px 24px;
            opacity: 0.3;
            pointer-events: none;
            z-index: -1;
        }

        /* Navbar modern dengan glassmorphism */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02), 0 1px 0 rgba(0, 0, 0, 0.05);
            padding: 0.6rem 0;
            border-bottom: 1px solid rgba(100, 116, 139, 0.12);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.7rem;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }

        .nav-link {
            font-weight: 500;
            color: #1e293b !important;
            transition: all 0.2s ease;
            margin: 0 2px;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .nav-link i {
            margin-right: 6px;
            font-size: 0.85rem;
        }

        .nav-link:hover {
            background: #eef2ff;
            color: #1e40af !important;
            transform: translateY(-1px);
        }

        .dropdown-menu {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(4px);
            padding: 0.5rem;
            margin-top: 0.5rem;
        }

        .dropdown-item {
            border-radius: 1rem;
            font-weight: 500;
            transition: 0.2s;
            padding: 0.5rem 1rem;
        }

        .dropdown-item:hover {
            background: #eef2ff;
            transform: translateX(4px);
        }

        /* Alert modern */
        .alert {
            border: none;
            border-radius: 1.25rem;
            padding: 1rem 1.5rem;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #e6f7e6;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
            border-left: 4px solid #b91c1c;
        }

        /* Container utama */
        .main-container {
            max-width: 1400px;
            margin: 1.8rem auto;
            padding: 0 24px;
        }

        /* Tombol umum */
        .btn-primary-soft {
            background: #2563eb;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            font-weight: 600;
            color: white;
            transition: 0.2s;
        }

        .btn-primary-soft:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.2);
        }

        .btn-outline-soft {
            border: 1.5px solid #cbd5e1;
            background: transparent;
            border-radius: 2rem;
            padding: 0.4rem 1.2rem;
            font-weight: 500;
            color: #334155;
            transition: 0.2s;
        }

        .btn-outline-soft:hover {
            background: #f1f5f9;
            border-color: #2563eb;
            color: #1e40af;
        }

        /* Footer sederhana */
        .footer-modern {
            margin-top: 3rem;
            background: transparent;
            padding: 1.5rem 0;
            text-align: center;
            color: #5b6e8c;
            font-size: 0.8rem;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.4rem;
            }
            .main-container {
                padding: 0 16px;
            }
            .nav-link {
                padding: 0.4rem 0.8rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-modern sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">SIPINJAM</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <!-- Left menu berdasarkan role -->
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <li class="nav-item"><a class="nav-link" href="/admin/dashboard"><i class="fas fa-home-alt me-1"></i>Dashboard</a></li>                            <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}"><i class="fas fa-tags"></i>Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('tools.index') }}"><i class="fas fa-tools"></i>Alat</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}"><i class="fas fa-users"></i>User</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.loans.index') }}"><i class="fas fa-hand-holding"></i>Peminjaman</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.returns.index') }}"><i class="fas fa-undo-alt"></i>Pengembalian</a></li>
                        @elseif(auth()->user()->role == 'petugas')
                            <li class="nav-item"><a class="nav-link" href="/petugas/dashboard"><i class="fas fa-check-circle"></i>Validasi</a></li>
                            <li class="nav-item"><a class="nav-link" href="/petugas/laporan"><i class="fas fa-chart-line"></i>Laporan</a></li>
                        @elseif(auth()->user()->role == 'peminjam')
                            <li class="nav-item"><a class="nav-link" href="/peminjam/dashboard"><i class="fas fa-list"></i>Daftar Alat</a></li>
                            <li class="nav-item"><a class="nav-link" href="/peminjam/riwayat"><i class="fas fa-history"></i>Riwayat Saya</a></li>
                        @endif
                    @endauth
                </ul>

                <!-- Right menu (user & logout) -->
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>{{ auth()->user()->name }}
                                <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size:0.7rem;">{{ ucfirst(auth()->user()->role) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link btn-outline-soft px-3" href="{{ route('login') }}"><i class="fas fa-key me-1"></i>Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> Terjadi kesalahan:
                <ul class="mb-0 mt-2 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer-modern">
        <div class="container">
            <p>&copy; {{ date('Y') }} SIPINJAM — Sistem Peminjaman Alat Sekolah</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>