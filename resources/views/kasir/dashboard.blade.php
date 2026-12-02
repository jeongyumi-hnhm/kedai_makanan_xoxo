<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Kasir — Kedai Makanan XOXO</title>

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

            /* Palet Pink - Biru - Putih */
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

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--xoxo-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 77, 141, 0.12) 0px, transparent 48%),
                radial-gradient(at 100% 0%, rgba(56, 189, 248, 0.16) 0px, transparent 48%),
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

        /* Sticky Glass Navbar */
        .xoxo-navbar {
            background: rgba(255, 255, 255, 0.9);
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

        /* Bento Cards & Stats */
        .bento-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            padding: 20px;
        }

        .stat-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 16px 18px;
            height: 100%;
            transition: transform 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border: 2px solid var(--xoxo-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Filter Tabs */
        .filter-pill {
            background: var(--xoxo-surface);
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 8px 16px;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: var(--shadow-pop-sm);
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .filter-pill:hover {
            background: var(--xoxo-pink-soft);
        }

        .filter-pill.active {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            box-shadow: 3px 3px 0px var(--xoxo-border);
        }

        /* Order Card */
        .order-card {
            background: var(--xoxo-surface);
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 6px 6px 0px var(--xoxo-pink);
        }

        .order-card-header {
            padding: 14px 18px;
            border-bottom: 2px solid var(--xoxo-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .order-card-header.needs-action {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
        }

        .order-card-header.in-progress {
            background: #EFF6FF;
        }

        .order-card-header.completed {
            background: #F0FDF4;
        }

        .table-badge {
            background: var(--xoxo-ink);
            color: #FFFFFF;
            border-radius: 12px;
            padding: 5px 12px;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
        }

        .status-chip {
            border: 1.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 4px 11px;
            font-size: 0.72rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .order-items-list {
            background: #F8FAFF;
            border: 1.5px solid #CBD5E1;
            border-radius: 14px;
            padding: 10px 12px;
            margin-bottom: 12px;
        }

        .proof-thumb-box {
            background: var(--xoxo-blue-soft);
            border: 2px dashed var(--xoxo-blue);
            border-radius: 14px;
            padding: 10px;
            margin-bottom: 12px;
        }

        .proof-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--xoxo-border);
            cursor: pointer;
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
            padding: 9px 16px;
            transition: all 0.15s ease;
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
            padding: 9px 16px;
            transition: all 0.15s ease;
        }

        .btn-xoxo-blue:hover {
            background: #1D4ED8;
            color: #FFFFFF;
        }

        .btn-xoxo-outline {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.84rem;
            padding: 8px 14px;
            transition: all 0.15s ease;
        }

        .btn-xoxo-outline:hover {
            background: var(--xoxo-pink-soft);
            color: var(--xoxo-ink);
        }

        /* Table Quick Selector Pills */
        .quick-table-pill {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: 14px;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: var(--shadow-pop-sm);
            transition: all 0.15s ease;
        }

        .quick-table-pill:hover {
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-blue);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

@php
    // Ambil koleksi pesanan dari variabel controller ($orders / $pendingOrders / $activeOrders)
    $allOrders = isset($orders)
        ? collect($orders)
        : collect($pendingOrders ?? [])->merge($activeOrders ?? [])->merge($completedOrders ?? [])->unique('id');

    $allTables = isset($tables) && count($tables) > 0
        ? $tables
        : \App\Models\Table::orderBy('table_number', 'asc')->get();

    $countPending = $allOrders->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])->count();
    $countProcess = $allOrders->whereIn('status', ['diproses', 'lunas'])->count();
    $countDone    = $allOrders->where('status', 'selesai')->count();
    $todayIncome  = $allOrders->whereIn('status', ['diproses', 'lunas', 'selesai'])->sum('total_price');
@endphp

<!-- NAVBAR -->
<nav class="xoxo-navbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo-badge brand-font">
                <i class="bi bi-heart-fill"></i> XOXO POS
            </span>
            <div>
                <div class="fw-bolder lh-1" style="font-size: 0.98rem;">Dashboard Kasir</div>
                <small class="text-muted fw-semibold" style="font-size: 0.74rem;">
                    Halo, {{ auth()->user()->name ?? 'Kasir XOXO' }} • {{ now()->translatedFormat('d M Y') }}
                </small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" onclick="window.location.reload()" class="btn btn-xoxo-outline">
                <i class="bi bi-arrow-clockwise text-primary"></i> Refresh
            </button>

            @if(auth()->check() && auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-xoxo-blue">
                    <i class="bi bi-speedometer2"></i> Panel Admin
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-xoxo-pink">
                    <i class="bi bi-box-arrow-right"></i> Keluar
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
    @if($errors->any())
        <div class="alert alert-danger border-2 border-dark rounded-4 fw-bold shadow-sm mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK RINGKAS KASIR -->
    <section class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: var(--xoxo-pink-soft); color: var(--xoxo-pink-dark);">
                    <i class="bi bi-bell-fill"></i>
                </div>
                <div>
                    <div class="small text-muted fw-bold">Perlu Verifikasi</div>
                    <div class="fs-4 fw-bolder brand-font text-danger">{{ $countPending }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                    <i class="bi bi-fire"></i>
                </div>
                <div>
                    <div class="small text-muted fw-bold">Sedang Diproses</div>
                    <div class="fs-4 fw-bolder brand-font text-primary">{{ $countProcess }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #DCFCE7; color: #166534;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <div class="small text-muted fw-bold">Selesai Hari Ini</div>
                    <div class="fs-4 fw-bolder brand-font text-success">{{ $countDone }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: linear-gradient(135deg, var(--xoxo-pink-soft), var(--xoxo-blue-soft)); color: var(--xoxo-ink);">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="small text-muted fw-bold">Omzet Terkonfirmasi</div>
                    <div class="fs-5 fw-bolder brand-font">Rp {{ number_format($todayIncome, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- AKSES CEPAT ORDER / CEK SEMUA MEJA -->
    @if($allTables->isNotEmpty())
        <section class="bento-card mb-4 py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <div class="fw-bolder small text-uppercase text-primary">
                    <i class="bi bi-qr-code-scan me-1"></i> Pintasan Buka Menu Meja (Bantu Input / Cek Pesanan)
                </div>
                <span class="small text-muted fw-semibold">Klik meja untuk masuk ke halaman pemesanan meja tersebut</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($allTables as $tbl)
                    @if(!empty($tbl->qr_token))
                        <a href="{{ route('customer.menu', $tbl->qr_token) }}" target="_blank" class="quick-table-pill">
                            <span>Meja #{{ $tbl->table_number }}</span>
                            @if($tbl->status === 'terisi')
                                <span class="badge bg-danger rounded-pill" style="font-size: 0.65rem;">Terisi</span>
                            @else
                                <span class="badge bg-success rounded-pill" style="font-size: 0.65rem;">Kosong</span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    <!-- FILTER TAB & PENCARIAN PESANAN -->
    <section class="row g-3 align-items-center mb-4">
        <div class="col-12 col-lg-7">
            <div class="d-flex gap-2 overflow-x-auto pb-1">
                <button type="button" class="filter-pill active" data-filter="all">
                    Semua ({{ $allOrders->count() }})
                </button>
                <button type="button" class="filter-pill" data-filter="pending">
                    🔔 Perlu Bayar / Verifikasi ({{ $countPending }})
                </button>
                <button type="button" class="filter-pill" data-filter="process">
                    🔥 Diproses ({{ $countProcess }})
                </button>
                <button type="button" class="filter-pill" data-filter="done">
                    ✅ Selesai ({{ $countDone }})
                </button>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-2 border-end-0 border-dark rounded-start-pill ps-3">
                    <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="orderSearchInput" class="form-control border-2 border-start-0 border-dark rounded-end-pill fw-semibold" placeholder="Cari invoice, nama pelanggan, atau nomor meja...">
            </div>
        </div>
    </section>

    <!-- DAFTAR KARTU PESANAN MASUK -->
    <section class="row g-4" id="ordersGrid">
        @forelse($allOrders as $order)
            @php
                $isPending = in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']);
                $isProcess = in_array($order->status, ['diproses', 'lunas']);
                $isDone    = $order->status === 'selesai';

                $groupKey = $isPending ? 'pending' : ($isProcess ? 'process' : 'done');
                $headerClass = $isPending ? 'needs-action' : ($isProcess ? 'in-progress' : 'completed');
                $isDana = in_array($order->payment_method, ['dana_statis', 'qris_dana']);

                $badgeConfig = match($order->status) {
                    'menunggu_pembayaran' => ['bg' => '#FEF08A', 'color' => '#854D0E', 'text' => 'Menunggu Bayar'],
                    'menunggu_verifikasi' => ['bg' => '#BAE6FD', 'color' => '#075985', 'text' => 'Verifikasi Bukti DANA'],
                    'diproses', 'lunas'   => ['bg' => '#FBCFE8', 'color' => '#9D174D', 'text' => 'Lunas • Diproses'],
                    'selesai'             => ['bg' => '#BBF7D0', 'color' => '#166534', 'text' => 'Selesai'],
                    default               => ['bg' => '#E2E8F0', 'color' => '#334155', 'text' => ucwords(str_replace('_', ' ', $order->status))],
                };
            @endphp

            <div class="col-12 col-md-6 col-xl-4 order-col"
                 data-group="{{ $groupKey }}"
                 data-search="{{ strtolower($order->invoice_number . ' ' . $order->customer_name . ' meja ' . ($order->table->table_number ?? '')) }}">
                <article class="order-card">
                    <!-- Header Kartu -->
                    <div class="order-card-header {{ $headerClass }}">
                        <div class="d-flex align-items-center gap-2">
                            <span class="table-badge">Meja #{{ $order->table->table_number ?? '-' }}</span>
                            <div>
                                <div class="fw-bolder lh-1" style="font-size: 0.92rem;">{{ $order->customer_name }}</div>
                                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">
                                    {{ $order->invoice_number }} • {{ $order->created_at->format('H:i') }}
                                </small>
                            </div>
                        </div>

                        <span class="status-chip" style="background: {{ $badgeConfig['bg'] }}; color: {{ $badgeConfig['color'] }};">
                            {{ $badgeConfig['text'] }}
                        </span>
                    </div>

                    <!-- Body Kartu -->
                    <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                        <div>
                            <!-- Metode Pembayaran -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-bold text-muted">Metode Bayar:</span>
                                @if($isDana)
                                    <span class="badge bg-primary rounded-pill px-3">💙 DANA / QRIS</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3">💵 Tunai (Cash)</span>
                                @endif
                            </div>

                            <!-- Item Pesanan -->
                            <div class="order-items-list">
                                @foreach($order->items as $item)
                                    <div class="d-flex justify-content-between small py-1 {{ !$loop->last ? 'border-bottom border-light-subtle' : '' }}">
                                        <span>
                                            <strong class="text-primary">{{ $item->quantity }}x</strong>
                                            {{ $item->menu->name ?? 'Menu' }}
                                        </span>
                                        <span class="fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach

                                @if(!empty($order->notes))
                                    <div class="mt-2 pt-2 border-top border-dashed small text-danger fw-semibold">
                                        <i class="bi bi-chat-left-text-fill me-1"></i> Catatan: {{ $order->notes }}
                                    </div>
                                @endif
                            </div>

                            <!-- Preview Bukti Transfer DANA jika ada -->
                            @if($isDana)
                                <div class="proof-thumb-box d-flex align-items-center justify-content-between gap-2">
                                    @if($order->payment_proof)
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('storage/' . $order->payment_proof) }}"
                                                 alt="Bukti DANA"
                                                 class="proof-thumb"
                                                 onclick="openProofModal('{{ asset('storage/' . $order->payment_proof) }}', '{{ $order->invoice_number }}', '{{ number_format($order->total_price, 0, ',', '.') }}')">
                                            <div>
                                                <div class="fw-bold small text-primary">Bukti DANA Terlampir</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">Klik foto untuk perbesar</small>
                                            </div>
                                        </div>
                                        <button type="button"
                                                class="btn btn-sm btn-light border border-dark rounded-pill fw-bold"
                                                onclick="openProofModal('{{ asset('storage/' . $order->payment_proof) }}', '{{ $order->invoice_number }}', '{{ number_format($order->total_price, 0, ',', '.') }}')">
                                            <i class="bi bi-zoom-in"></i>
                                        </button>
                                    @else
                                        <div class="small fw-semibold text-muted">
                                            <i class="bi bi-clock-history text-warning me-1"></i> Pelanggan belum upload screenshot DANA.
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Total & Tombol Aksi Kasir -->
                        <div class="pt-2 border-top border-2 border-dark">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="small fw-bold text-muted">Total Tagihan</span>
                                <span class="fs-5 fw-bolder brand-font" style="color: var(--xoxo-pink);">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @if($isPending)
                                    @if($isDana)
                                        <!-- Verifikasi Langsung DANA -->
                                        <form action="{{ route('kasir.order.pay', $order->id) }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <input type="hidden" name="payment_method" value="{{ $order->payment_method ?: 'dana_statis' }}">
                                            <input type="hidden" name="amount_paid" value="{{ $order->total_price }}">
                                            <button type="submit" class="btn btn-xoxo-blue w-100">
                                                <i class="bi bi-patch-check-fill me-1"></i> Verifikasi & Lunasi
                                            </button>
                                        </form>
                                    @else
                                        <!-- Buka Kalkulator Tunai -->
                                        <button type="button"
                                                class="btn btn-xoxo-pink flex-grow-1"
                                                onclick="openCashModal({{ $order->id }}, '{{ $order->invoice_number }}', '{{ addslashes($order->customer_name) }}', '{{ $order->table->table_number ?? '-' }}', {{ $order->total_price }})">
                                            <i class="bi bi-cash-stack me-1"></i> Terima Tunai
                                        </button>
                                    @endif
                                @endif

                                @if($isProcess)
                                    <form action="{{ route('kasir.order.complete', $order->id) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-xoxo-blue w-100">
                                            <i class="bi bi-check2-all me-1"></i> Tandai Selesai
                                        </button>
                                    </form>
                                @endif

                                @if(!$isPending && Route::has('kasir.receipt'))
                                    <a href="{{ route('kasir.receipt', $order->id) }}" target="_blank" class="btn btn-xoxo-outline" title="Cetak Struk">
                                        <i class="bi bi-printer-fill"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="bento-card text-center py-5">
                    <div class="display-4 mb-2">🧋✨</div>
                    <h4 class="fw-bold">Belum Ada Pesanan Masuk</h4>
                    <p class="text-muted small mb-0">Pesanan baru dari pelanggan yang scan QR meja akan otomatis muncul di sini.</p>
                </div>
            </div>
        @endforelse
    </section>
</main>

<!-- MODAL KALKULATOR PEMBAYARAN TUNAI -->
<div class="modal fade" id="cashPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-3 border-dark rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-2 border-dark" style="background: linear-gradient(135deg, var(--xoxo-pink-soft), var(--xoxo-blue-soft));">
                <div>
                    <h5 class="modal-title fw-bolder brand-font mb-0">💵 Konfirmasi Pembayaran Tunai</h5>
                    <small class="fw-bold text-primary" id="cashModalSubtitle">Invoice #</small>
                </div>
                <button type="button" class="btn-close border border-2 border-dark rounded-circle p-2" data-bs-dismiss="modal"></button>
            </div>

            <form id="cashPaymentForm" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="cash">
                <div class="modal-body p-4">
                    <div class="bg-light border-2 border-dark rounded-4 p-3 mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Total Tagihan</span>
                        <span class="fs-4 fw-bolder brand-font text-danger" id="cashModalTotalText">Rp 0</span>
                    </div>

                    <label class="form-label fw-bold small">Uang Tunai Diterima (Rp) *</label>
                    <input type="number" name="amount_paid" id="cashAmountInput" class="form-control form-control-lg border-2 border-dark rounded-3 fw-bolder mb-2" required min="0">

                    <!-- Tombol Nominal Cepat -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill fw-bold" id="btnExactCash">Uang Pas</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="setCashAmount(20000)">Rp 20.000</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="setCashAmount(50000)">Rp 50.000</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="setCashAmount(100000)">Rp 100.000</button>
                    </div>

                    <div class="p-3 rounded-4 border-2 border-dark d-flex justify-content-between align-items-center" style="background: var(--xoxo-blue-soft);">
                        <span class="fw-bold text-dark">Kembalian</span>
                        <span class="fs-4 fw-bolder brand-font text-primary" id="cashChangeText">Rp 0</span>
                    </div>
                </div>

                <div class="modal-footer border-top border-2 border-dark">
                    <button type="button" class="btn btn-xoxo-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-xoxo-pink px-4" id="confirmCashSubmitBtn">
                        <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Lunas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ZOOM BUKTI TRANSFER DANA -->
<div class="modal fade" id="proofZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-3 border-dark rounded-4">
            <div class="modal-header border-bottom border-2 border-dark">
                <div>
                    <h6 class="modal-title fw-bolder mb-0" id="proofModalTitle">Bukti Transfer DANA</h6>
                    <small class="text-primary fw-bold" id="proofModalAmount">Tagihan: Rp 0</small>
                </div>
                <button type="button" class="btn-close border border-2 border-dark rounded-circle p-2" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3 bg-light">
                <img id="proofModalImg" src="" alt="Bukti Transfer" class="img-fluid rounded-3 border border-2 border-dark">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentBill = 0;
    const cashModal = new bootstrap.Modal(document.getElementById('cashPaymentModal'));
    const proofModal = new bootstrap.Modal(document.getElementById('proofZoomModal'));

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function openCashModal(orderId, invoice, customerName, tableNo, total) {
        currentBill = Number(total);
        document.getElementById('cashPaymentForm').action = `/kasir/order/${orderId}/pay`;
        document.getElementById('cashModalSubtitle').textContent = `${invoice} • Meja #${tableNo} (${customerName})`;
        document.getElementById('cashModalTotalText').textContent = formatRupiah(currentBill);

        const input = document.getElementById('cashAmountInput');
        input.min = currentBill;
        input.value = currentBill;
        document.getElementById('btnExactCash').onclick = () => setCashAmount(currentBill);

        calculateChange();
        cashModal.show();
    }

    function setCashAmount(amount) {
        document.getElementById('cashAmountInput').value = amount;
        calculateChange();
    }

    function calculateChange() {
        const paid = Number(document.getElementById('cashAmountInput').value || 0);
        const diff = paid - currentBill;
        const changeEl = document.getElementById('cashChangeText');
        const submitBtn = document.getElementById('confirmCashSubmitBtn');

        if (diff < 0) {
            changeEl.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
            changeEl.classList.replace('text-primary', 'text-danger');
            submitBtn.disabled = true;
        } else {
            changeEl.textContent = formatRupiah(diff);
            changeEl.classList.replace('text-danger', 'text-primary');
            submitBtn.disabled = false;
        }
    }

    document.getElementById('cashAmountInput').addEventListener('input', calculateChange);

    function openProofModal(imgUrl, invoice, formattedTotal) {
        document.getElementById('proofModalImg').src = imgUrl;
        document.getElementById('proofModalTitle').textContent = `Bukti DANA — ${invoice}`;
        document.getElementById('proofModalAmount').textContent = `Seharusnya Diterima: Rp ${formattedTotal}`;
        proofModal.show();
    }

    // Filter Tab & Live Search Pesanan
    let activeGroup = 'all';
    const filterButtons = document.querySelectorAll('.filter-pill');
    const orderCols = document.querySelectorAll('.order-col');
    const searchInput = document.getElementById('orderSearchInput');

    function filterOrders() {
        const q = (searchInput.value || '').toLowerCase().trim();
        orderCols.forEach(col => {
            const matchGroup = (activeGroup === 'all' || col.dataset.group === activeGroup);
            const matchSearch = col.dataset.search.includes(q);
            col.classList.toggle('d-none', !(matchGroup && matchSearch));
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeGroup = btn.dataset.filter;
            filterOrders();
        });
    });

    searchInput.addEventListener('input', filterOrders);
</script>
</body>
</html>