<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Transaksi — Admin Kedai Makanan XOXO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">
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

        .xoxo-navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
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

        .bento-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            padding: 22px;
        }

        .stat-box {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 18px;
            height: 100%;
        }

        .btn-xoxo-pink {
            background: var(--xoxo-pink);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.85rem;
            padding: 8px 18px;
        }

        .btn-xoxo-pink:hover {
            background: var(--xoxo-pink-dark);
            color: #FFFFFF;
        }

        .btn-xoxo-blue {
            background: var(--xoxo-blue);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.85rem;
            padding: 8px 18px;
        }

        .btn-xoxo-blue:hover {
            background: #1D4ED8;
            color: #FFFFFF;
        }

        .xoxo-table thead th {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            color: var(--xoxo-ink);
            font-weight: 800;
            font-size: 0.78rem;
            text-transform: uppercase;
            border-bottom: 2px solid var(--xoxo-border);
            padding: 13px 14px;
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

<nav class="xoxo-navbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
            <span class="brand-logo-badge brand-font">
                <i class="bi bi-heart-fill"></i> XOXO ADMIN
            </span>
            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-pill-link">
                    <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                </a>
                <a href="{{ route('admin.menus.index') }}" class="nav-pill-link">
                    <i class="bi bi-cup-hot-fill me-1"></i> Kelola Menu
                </a>
                <a href="{{ route('admin.tables.index') }}" class="nav-pill-link">
                    <i class="bi bi-qr-code me-1"></i> Meja & QR
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-pill-link active">
                    <i class="bi bi-bar-chart-fill me-1"></i> Laporan
                </a>
                <a href="{{ route('kasir.dashboard') }}" target="_blank" class="nav-pill-link">
                    <i class="bi bi-display me-1"></i> Mode Kasir
                </a>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-xoxo-pink">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<main class="container py-4">

    <!-- Filter Tanggal & Tombol Cetak -->
    <div class="bento-card mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-5">
                <span class="badge rounded-pill px-3 py-1 fw-bold border border-dark mb-2" style="background: var(--xoxo-pink-soft); color: var(--xoxo-pink-dark);">
                    📊 Rekap Penjualan Kedai XOXO
                </span>
                <h1 class="h3 fw-bolder mb-1">Laporan Transaksi</h1>
                <p class="text-muted small mb-0">
                    Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>
                </p>
            </div>

            <div class="col-lg-7">
                <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 align-items-end justify-content-lg-end">
                    <div class="col-6 col-sm-4">
                        <label class="form-label small fw-bold mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="form-control border-2 border-dark rounded-3 fw-semibold">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label class="form-label small fw-bold mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="form-control border-2 border-dark rounded-3 fw-semibold">
                    </div>
                    <div class="col-12 col-sm-auto d-flex gap-2">
                        <button type="submit" class="btn btn-xoxo-blue">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-xoxo-pink">
                            <i class="bi bi-printer-fill me-1"></i> Cetak
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Ringkasan Omzet (Menggunakan variabel langsung dari ReportController) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <div class="small fw-bold text-muted mb-1">Total Pendapatan</div>
                <div class="fs-4 fw-bolder brand-font text-primary">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <div class="small fw-bold text-muted mb-1">Jumlah Transaksi</div>
                <div class="fs-4 fw-bolder brand-font text-dark">{{ $totalTransactions ?? 0 }} Order</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <div class="small fw-bold text-muted mb-1">Pembayaran Tunai</div>
                <div class="fs-5 fw-bolder brand-font text-success">Rp {{ number_format($cashTotal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <div class="small fw-bold text-muted mb-1">Pembayaran DANA</div>
                <div class="fs-5 fw-bolder brand-font" style="color: var(--xoxo-pink);">Rp {{ number_format($qrisTotal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi ($payments) -->
    <div class="bento-card">
        <div class="table-responsive rounded-4 border border-2 border-dark">
            <table class="table xoxo-table mb-0">
                <thead>
                    <tr>
                        <th>Waktu Lunas</th>
                        <th>No. Invoice</th>
                        <th>Meja & Pelanggan</th>
                        <th>Item Menu</th>
                        <th>Metode</th>
                        <th>Kasir</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($payments) && $payments->count() > 0)
                        @foreach($payments as $pay)
                            @php
                                $orderObj = $pay->order;
                                $isDana   = in_array($pay->payment_method, ['dana_statis', 'qris_dana']);
                            @endphp
                            <tr>
                                <td class="small fw-semibold text-muted">
                                    {{ $pay->paid_at ? \Carbon\Carbon::parse($pay->paid_at)->format('d M Y, H:i') : $pay->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="fw-bold text-primary">
                                    {{ $orderObj->invoice_number ?? ('PAY-' . $pay->id) }}
                                </td>
                                <td>
                                    <span class="badge bg-dark rounded-pill px-2 me-1">
                                        Meja {{ $orderObj->table->table_number ?? '-' }}
                                    </span>
                                    <span class="fw-semibold">{{ $orderObj->customer_name ?? '-' }}</span>
                                </td>
                                <td class="small">
                                    @if($orderObj && $orderObj->items->count() > 0)
                                        @foreach($orderObj->items as $item)
                                            <div>{{ $item->quantity }}x {{ $item->menu->name ?? 'Menu' }}</div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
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
                                <td class="small fw-semibold">
                                    {{ $pay->cashier->name ?? 'Kasir' }}
                                </td>
                                <td class="text-end fw-bolder brand-font" style="color: var(--xoxo-pink);">
                                    Rp {{ number_format($pay->amount_due, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted fw-bold">
                                Tidak ada data transaksi lunas pada periode tanggal yang dipilih.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</main>
</body>
</html>