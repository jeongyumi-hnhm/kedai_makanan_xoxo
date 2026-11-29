<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kedai Makanan XOXO</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-color: #e11d48;
            --brand-hover: #be123c;
            --brand-light: #ffe4e6;
            --sidebar-bg: #0f172a;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .sidebar {
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: #94a3b8;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .sidebar .brand-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.15rem;
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 16px 12px;
            margin: 0;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 6px;
            transition: all 0.2s ease;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: var(--brand-color);
            color: #ffffff;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .navbar-top {
            background: #ffffff;
            border-radius: 16px;
            padding: 14px 24px;
            margin-bottom: 28px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .btn-brand {
            background-color: var(--brand-color);
            color: white;
            border-radius: 8px;
            font-weight: 500;
            border: none;
        }
        .btn-brand:hover {
            background-color: var(--brand-hover);
            color: white;
        }
        @media (max-width: 991px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar Navigasi -->
    <aside class="sidebar">
        <div class="brand-title">
            <span class="badge bg-danger rounded-pill px-2 py-1">XOXO</span>
            <span>Kedai XOXO</span>
        </div>
        <ul class="sidebar-menu">
            @if(Auth::check() && Auth::user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> Dashboard Admin
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-richtext"></i> Kelola Menu
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                        <i class="bi bi-qr-code"></i> Kelola Meja & QR
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Transaksi
                    </a>
                </li>

                <!-- Mode Akses Cepat Admin -->
                <li class="mt-4 mb-2 ps-3">
                    <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Mode Pratinjau</small>
                </li>
                <li>
                    <a href="{{ route('kasir.dashboard') }}" target="_blank" class="text-warning">
                        <i class="bi bi-display"></i> Mode Kasir <i class="bi bi-box-arrow-up-right ms-auto" style="font-size: 0.75rem;"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.simulate.customer') }}" target="_blank" class="text-info">
                        <i class="bi bi-phone"></i> Mode Pelanggan <i class="bi bi-box-arrow-up-right ms-auto" style="font-size: 0.75rem;"></i>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Antrean & Kasir
                    </a>
                </li>
            @endif
        </ul>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">
        <header class="navbar-top">
            <div>
                <h5 class="mb-0 fw-bold">@yield('page-title', 'Kedai Makanan XOXO')</h5>
                <small class="text-muted">Selamat bertugas, <strong>{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }})</small>
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </header>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>