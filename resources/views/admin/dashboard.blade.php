<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin — Kedai Makanan XOXO</title>

    <!-- Google Fonts: Space Grotesk & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --xoxo-bg: #F9FAFF;
            --xoxo-surface: #FFFFFF;
            --xoxo-ink: #14162E;
            --xoxo-muted: #646A8A;
            --xoxo-pink: #FF4D8D;
            --xoxo-pink-dark: #E12D70;
            --xoxo-pink-soft: #FFE6F0;
            --xoxo-blue: #2563EB;
            --xoxo-sky: #38BDF8;
            --xoxo-blue-soft: #E0F2FE;
            --xoxo-border: #14162E;
            --radius-xl: 24px;
            --radius-lg: 18px;
            --radius-pill: 999px;
            --shadow-pop: 4px 4px 0px #14162E;
            --shadow-pop-sm: 2px 2px 0px #14162E;
        }

        body {
            background-color: var(--xoxo-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 77, 141, 0.13) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(56, 189, 248, 0.17) 0px, transparent 50%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 22px 22px;
            color: var(--xoxo-ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding-bottom: 60px;
        }

        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
        }

        /* Navbar */
        .xoxo-navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 2.5px solid var(--xoxo-border);
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: 12px 0;
        }

        .brand-logo-badge {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #fff;
            border: 2px solid var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
            border-radius: 14px;
            padding: 6px 14px;
            font-weight: 800;
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-pill-link {
            color: var(--xoxo-ink);
            font-weight: 700;
            font-size: 0.86rem;
            padding: 7px 14px;
            border-radius: var(--radius-pill);
            text-decoration: none;
            border: 2px solid transparent;
            transition: all 0.15s ease;
        }

        .nav-pill-link:hover {
            background: var(--xoxo-pink-soft);
            color: var(--xoxo-pink-dark);
        }

        .nav-pill-link.active {
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-blue);
            border-color: var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
        }

        /* Hero Banner */
        .admin-hero {
            background: linear-gradient(125deg, #FF4D8D 0%, #A855F7 50%, #2563EB 100%);
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            color: #FFFFFF;
            padding: 26px 28px;
            position: relative;
            overflow: hidden;
        }

        .admin-hero::after {
            content: "ADMIN";
            position: absolute;
            right: -12px;
            bottom: -22px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 6rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.14);
            pointer-events: none;
            line-height: 1;
        }

        /* Bento Cards */
        .bento-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            padding: 22px;
        }

        .kpi-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 18px;
            height: 100%;
            transition: transform 0.18s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
        }

        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            border: 2px solid var(--xoxo-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        /* Shortcut Action Tiles */
        .shortcut-tile {
            background: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 16px;
            text-decoration: none;
            color: var(--xoxo-ink);
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.18s ease;
            height: 100%;
        }

        .shortcut-tile:hover {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            color: var(--xoxo-ink);
            transform: translate(-2px, -2px);
            box-shadow: var(--shadow-pop);
        }

        /* Buttons */
        .btn-xoxo-pink {
            background: var(--xoxo-pink);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.85rem;
            padding: 8px 16px;
        }

        .btn-xoxo-pink:hover {
            background: var(--xoxo-pink-dark);
            color: #FFFFFF;
        }

        .btn-xoxo-white {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.85rem;
            padding: 8px 16px;
        }

        .btn-xoxo-white:hover {
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-blue);
        }

        /* Table Styling */
        .xoxo-table thead th {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            color: var(--xoxo-ink);
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom: 2px solid var(--xoxo-border);
            padding: 12px 14px;
        }

        .xoxo-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 0.88rem;
            border-bottom: 1px solid #E2E8F0;
        }
    </style>
</head>
<body>

@php
    $allTables = \App\Models\Table::orderBy('table_number', 'asc')->get();
@endphp

<!-- NAVBAR ADMIN -->
<nav class="xoxo-navbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
            <span class="brand-logo-badge brand-font">
                <i class="bi bi-heart-fill"></i> XOXO ADMIN
            </span>

            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-pill-link active">
                    <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                </a>
                <a href="{{ route('admin.menus.index') }}" class="nav-pill-link">
                    <i class="bi bi-cup-hot-fill me-1"></i> Kelola Menu
                </a>
                <a href="{{ route('admin.tables.index') }}" class="nav-pill-link">
                    <i class="bi bi-qr-code me-1"></i> Meja & QR
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-pill-link">
                    <i class="bi bi-bar-chart-fill me-1"></i> Laporan
                </a>
                <a href="{{ route('kasir.dashboard') }}" target="_blank" class="nav-pill-link">
                    <i class="bi bi-display me-1"></i> Mode Kasir
                </a>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-xoxo-pink">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">

    <!-- Alert Feedback Laravel -->
    @if(session('success'))
        <div class="alert alert-success border-2 border-dark rounded-4 fw-bold shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-2 border-dark rounded-4 fw-bold shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        </div>
    @endif

    <!-- HERO BANNER ADMIN -->
    <section class="admin-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary border border-dark rounded-pill px-3 py-2 fw-bold mb-2">
                    ✨ Ringkasan Operasional Kedai XOXO
                </span>
                <h1 class="h2 fw-bolder mb-1">Selamat bertugas, {{ auth()->user()->name ?? 'Admin Kedai' }}! 👋</h1>
                <p class="mb-0 opacity-95 small">
                    Pantau pendapatan harian, kelola katalog menu, atur kode QR meja, dan akses mode kasir maupun pelanggan secara real-time.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end position-relative z-1">
                <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="{{ route('kasir.dashboard') }}" target="_blank" class="btn btn-xoxo-white">
                        <i class="bi bi-display text-primary me-1"></i> Mode Kasir
                    </a>
                    <a href="{{ route('admin.menus.create') }}" class="btn btn-xoxo-white">
                        <i class="bi bi-plus-circle-fill text-danger me-1"></i> Tambah Menu
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 KPI STATISTIK HARI INI -->
    <section class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-muted">Pendapatan Hari Ini</span>
                    <div class="kpi-icon" style="background: var(--xoxo-pink-soft); color: var(--xoxo-pink-dark);">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bolder brand-font text-primary">
                    Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}
                </div>
                <small class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Pembayaran Lunas</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-muted">Pesanan Masuk</span>
                    <div class="kpi-icon" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bolder brand-font text-dark">
                    {{ $todayOrdersCount ?? 0 }} <span class="fs-6 fw-semibold text-muted">Pesanan</span>
                </div>
                <small class="text-muted fw-semibold">Transaksi hari ini</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-muted">Katalog Menu</span>
                    <div class="kpi-icon" style="background: #DCFCE7; color: #15803D;">
                        <i class="bi bi-cup-hot-fill"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bolder brand-font text-dark">
                    {{ $menuCount ?? 0 }} <span class="fs-6 fw-semibold text-muted">Item</span>
                </div>
                <a href="{{ route('admin.menus.index') }}" class="small fw-bold text-primary text-decoration-none">
                    Kelola menu →
                </a>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-bold text-muted">Meja Terisi</span>
                    <div class="kpi-icon" style="background: #F3E8FF; color: #7E22CE;">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bolder brand-font text-dark">
                    {{ $occupiedTablesCount ?? 0 }} / {{ $totalTablesCount ?? 0 }}
                </div>
                <a href="{{ route('admin.tables.index') }}" class="small fw-bold text-primary text-decoration-none">
                    Kelola meja →
                </a>
            </div>
        </div>
    </section>

    <!-- NAVIGASI UTAMA & MODE PRATINJAU -->
    <section class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.menus.index') }}" class="shortcut-tile">
                <div class="kpi-icon flex-shrink-0" style="background: var(--xoxo-pink-soft); color: var(--xoxo-pink);">
                    <i class="bi bi-journal-richtext"></i>
                </div>
                <div>
                    <div class="fw-bolder">Kelola Menu</div>
                    <small class="text-muted">Tambah, edit harga, & ubah status stok</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.tables.index') }}" class="shortcut-tile">
                <div class="kpi-icon flex-shrink-0" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
                <div>
                    <div class="fw-bolder">Kelola Meja & QR</div>
                    <small class="text-muted">Cetak kartu QR & reset status meja</small>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.reports.index') }}" class="shortcut-tile">
                <div class="kpi-icon flex-shrink-0" style="background: #F3E8FF; color: #7E22CE;">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                </div>
                <div>
                    <div class="fw-bolder">Laporan Transaksi</div>
                    <small class="text-muted">Rekap pendapatan & cetak laporan</small>
                </div>
            </a>
        </div>
    </section>

    <!-- MODE PRATINJAU PELANGGAN PER MEJA -->
    @if($allTables->isNotEmpty())
        <section class="bento-card mb-4 py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <span class="fw-bolder small text-uppercase text-primary">
                    <i class="bi bi-phone-vibrate-fill me-1"></i> Mode Pelanggan — Buka Halaman Order per Meja
                </span>
                <small class="text-muted fw-semibold">Klik meja mana pun untuk masuk ke tampilan pelanggan meja tersebut</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($allTables as $tbl)
                    <a href="{{ route('admin.simulate.customer', $tbl->id) }}"
                       target="_blank"
                       class="btn btn-sm bg-white border-2 border-dark rounded-pill fw-bold px-3 shadow-sm">
                        Meja {{ $tbl->table_number }}
                        @if($tbl->status === 'terisi')
                            <span class="badge bg-danger rounded-pill ms-1">Terisi</span>
                        @else
                            <span class="badge bg-success rounded-pill ms-1">Kosong</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- TABEL AKTIVITAS TRANSAKSI HARI INI -->
    <section class="bento-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h5 class="fw-bolder mb-0">🕒 Aktivitas Transaksi Hari Ini</h5>
                <small class="text-muted">Daftar pesanan terbaru dari seluruh meja</small>
            </div>
            <span class="badge bg-white text-primary border border-2 border-dark rounded-pill px-3 py-1 fw-bold">
                Realtime
            </span>
        </div>

        <div class="table-responsive rounded-4 border border-2 border-dark">
            <table class="table xoxo-table mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Meja</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders ?? [] as $ord)
                        @php
                            $isDana = in_array($ord->payment_method, ['dana_statis', 'qris_dana']);
                            $statusBadge = match($ord->status) {
                                'menunggu_pembayaran' => ['class' => 'bg-warning text-dark', 'label' => 'Belum Bayar'],
                                'menunggu_verifikasi' => ['class' => 'bg-info text-dark', 'label' => 'Verifikasi DANA'],
                                'diproses', 'lunas'   => ['class' => 'bg-primary text-white', 'label' => 'Lunas • Diproses'],
                                'selesai'             => ['class' => 'bg-success text-white', 'label' => 'Selesai'],
                                default               => ['class' => 'bg-secondary text-white', 'label' => ucwords(str_replace('_', ' ', $ord->status))],
                            };
                        @endphp
                        <tr>
                            <td class="fw-bold text-primary">{{ $ord->invoice_number }}</td>
                            <td>
                                <span class="badge bg-dark rounded-pill px-3">
                                    Meja {{ $ord->table->table_number ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $ord->customer_name }}</td>
                            <td>
                                @if($isDana)
                                    <span class="badge rounded-pill" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue); border: 1px solid #93C5FD;">
                                        💙 DANA
                                    </span>
                                @else
                                    <span class="badge rounded-pill" style="background: #DCFCE7; color: #166534; border: 1px solid #86EFAC;">
                                        💵 Tunai
                                    </span>
                                @endif
                            </td>
                            <td class="fw-bolder brand-font" style="color: var(--xoxo-pink);">
                                Rp {{ number_format($ord->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge {{ $statusBadge['class'] }} rounded-pill px-3">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </td>
                            <td class="text-muted small fw-semibold">{{ $ord->created_at->format('H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted fw-semibold">
                                Belum ada transaksi masuk hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>