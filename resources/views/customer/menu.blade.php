<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu Order — Kedai Makanan XOXO</title>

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

            /* Palet Pink - Biru - Putih (Gen Z & Alpha Aesthetic) */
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
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background-color: var(--xoxo-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 77, 141, 0.14) 0px, transparent 50%),
                radial-gradient(at 100% 10%, rgba(56, 189, 248, 0.18) 0px, transparent 50%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 22px 22px;
            color: var(--xoxo-ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding-bottom: 120px;
            overflow-x: hidden;
        }

        h1, h2, h3, .brand-font {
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

        .table-pill {
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-blue);
            border: 2px solid var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
            border-radius: var(--radius-pill);
            padding: 6px 14px;
            font-weight: 800;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Hero Banner Bento (Pink - Biru Gradient) */
        .hero-bento {
            background: linear-gradient(125deg, #FF4D8D 0%, #A855F7 48%, #2563EB 100%);
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            color: #fff;
            padding: 26px 28px;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }

        .hero-bento::after {
            content: "XOXO";
            position: absolute;
            right: -10px;
            bottom: -22px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 6.5rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.14);
            pointer-events: none;
            line-height: 1;
        }

        .hero-tag {
            background: #FFFFFF;
            color: var(--xoxo-pink-dark);
            border: 1.5px solid var(--xoxo-border);
            font-size: 0.74rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: var(--radius-pill);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .hero-glass-stat {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            border-radius: 20px;
            padding: 14px 18px;
        }

        /* Active Order Ribbon */
        .active-order-card {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 12px 16px;
        }

        /* Search Box */
        .search-wrapper {
            position: relative;
        }

        .xoxo-search {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            padding: 12px 20px 12px 46px;
            font-weight: 600;
            font-size: 0.94rem;
            color: var(--xoxo-ink);
            transition: all 0.2s ease;
        }

        .xoxo-search:focus {
            outline: none;
            box-shadow: 4px 4px 0px var(--xoxo-pink);
            border-color: var(--xoxo-pink);
            transform: translate(-1px, -1px);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            color: var(--xoxo-pink);
        }

        /* Horizontal Category Pills */
        .category-scroll {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 4px 2px 10px 2px;
            scrollbar-width: none;
        }

        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .cat-pill {
            background: var(--xoxo-surface);
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 8px 18px;
            font-weight: 700;
            font-size: 0.86rem;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: var(--shadow-pop-sm);
        }

        .cat-pill:hover {
            background: var(--xoxo-pink-soft);
            transform: translateY(-2px);
        }

        .cat-pill.active {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0px var(--xoxo-border);
        }

        /* Bento Menu Card */
        .menu-card {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
            position: relative;
        }

        .menu-card:hover {
            transform: translate(-2px, -4px);
            box-shadow: 6px 6px 0px var(--xoxo-pink);
        }

        .menu-card.sold-out {
            opacity: 0.65;
            filter: grayscale(0.75);
        }

        .menu-img-wrap {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            border-bottom: 2px solid var(--xoxo-border);
            background: linear-gradient(135deg, var(--xoxo-pink-soft), var(--xoxo-blue-soft));
        }

        .menu-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .menu-card:hover .menu-img-wrap img {
            transform: scale(1.06);
        }

        .badge-cat {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            color: var(--xoxo-blue);
            border: 1.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 3px 11px;
            font-size: 0.72rem;
            font-weight: 800;
            box-shadow: 2px 2px 0px rgba(20, 22, 46, 0.15);
        }

        .menu-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        .menu-title {
            font-weight: 800;
            font-size: 1.05rem;
            line-height: 1.25;
            margin-bottom: 6px;
            color: var(--xoxo-ink);
        }

        .menu-desc {
            font-size: 0.82rem;
            color: var(--xoxo-muted);
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .menu-price {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 1.12rem;
            color: var(--xoxo-blue);
        }

        /* Add & Qty Buttons */
        .btn-add-xoxo {
            background: var(--xoxo-pink);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.84rem;
            padding: 7px 15px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .btn-add-xoxo:hover {
            background: var(--xoxo-pink-dark);
        }

        .btn-add-xoxo:active {
            transform: translate(2px, 2px);
            box-shadow: 0px 0px 0px var(--xoxo-border);
        }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 3px;
            gap: 8px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1.5px solid var(--xoxo-border);
            background: var(--xoxo-pink);
            color: #FFFFFF;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .qty-btn:active {
            transform: scale(0.9);
        }

        .qty-val {
            font-weight: 800;
            font-size: 0.9rem;
            min-width: 18px;
            text-align: center;
            color: var(--xoxo-ink);
        }

        /* Sticky Floating Cart Bar */
        .floating-cart-wrap {
            position: fixed;
            bottom: 18px;
            left: 0;
            right: 0;
            z-index: 1030;
            padding: 0 16px;
            pointer-events: none;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.25s ease;
        }

        .floating-cart-wrap.hidden-bar {
            transform: translateY(130%);
            opacity: 0;
        }

        .floating-cart-bar {
            max-width: 580px;
            margin: 0 auto;
            background: linear-gradient(135deg, #1E1B4B 0%, #1D4ED8 100%);
            color: #fff;
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3), 4px 4px 0px var(--xoxo-pink);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            pointer-events: auto;
            cursor: pointer;
            transition: transform 0.18s ease;
        }

        .floating-cart-bar:hover {
            transform: translateY(-2px);
        }

        .cart-count-badge {
            background: var(--xoxo-pink);
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            font-weight: 800;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        /* Checkout Offcanvas Drawer */
        .xoxo-offcanvas {
            background: var(--xoxo-bg);
            border-left: 2.5px solid var(--xoxo-border) !important;
            border-top-left-radius: 28px;
            border-bottom-left-radius: 28px;
            width: 100% !important;
            max-width: 460px;
        }

        @media (max-width: 576px) {
            .xoxo-offcanvas {
                border-left: none !important;
                border-top: 2.5px solid var(--xoxo-border) !important;
                border-top-left-radius: 28px;
                border-top-right-radius: 28px;
                border-bottom-left-radius: 0;
                height: 92vh !important;
            }
        }

        .cart-item-box {
            background: var(--xoxo-surface);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 12px;
            margin-bottom: 12px;
        }

        .note-input {
            background: var(--xoxo-blue-soft);
            border: 1.5px dashed #93C5FD;
            border-radius: 10px;
            font-size: 0.8rem;
            padding: 6px 10px;
            width: 100%;
            margin-top: 8px;
            color: var(--xoxo-ink);
        }

        .note-input:focus {
            outline: none;
            border-style: solid;
            border-color: var(--xoxo-pink);
            background: #fff;
        }

        /* Payment Selector Cards */
        .pay-option {
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            background: var(--xoxo-surface);
            padding: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: var(--shadow-pop-sm);
        }

        .pay-option.active {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            border-color: var(--xoxo-pink);
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px var(--xoxo-pink);
        }

        .dana-box {
            background: var(--xoxo-blue-soft);
            border: 2px solid var(--xoxo-blue);
            border-radius: var(--radius-lg);
            padding: 12px 14px;
        }

        .btn-checkout-submit {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #fff;
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop);
            font-weight: 800;
            font-size: 1rem;
            padding: 14px 24px;
            width: 100%;
            transition: all 0.15s ease;
        }

        .btn-checkout-submit:hover {
            opacity: 0.95;
            color: #fff;
            transform: translate(-1px, -1px);
        }

        .btn-checkout-submit:active {
            transform: translate(2px, 2px);
            box-shadow: none;
        }
    </style>
</head>
<body>

@php
    $tableNumber = $table->table_number ?? '01';
    $qrToken = $table->qr_token ?? request()->route('token');
    $categoryList = isset($categories) && count($categories) > 0
        ? $categories
        : $menus->map(fn($m) => is_object($m->category) ? $m->category : (object)['name' => $m->category ?? 'Menu'])->unique('name');
@endphp

<!-- STICKY TOP NAVBAR -->
<nav class="xoxo-navbar">
    <div class="container d-flex align-items-center justify-content-between" style="max-width: 1060px;">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo-badge brand-font">
                <i class="bi bi-heart-fill text-white"></i> XOXO
            </span>
            <div class="d-none d-sm-block">
                <div class="fw-bold lh-1" style="font-size: 0.95rem;">Kedai Makanan XOXO</div>
                <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Scan • Order • Chill ✨</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="table-pill">
                <i class="bi bi-qr-code-scan"></i> Meja #{{ $tableNumber }}
            </span>

            @if(isset($activeOrders) && $activeOrders->isNotEmpty())
                <a href="{{ route('customer.order.status', $activeOrders->first()->invoice_number) }}"
                   class="btn btn-sm bg-white text-dark rounded-pill fw-bold px-3 border-2 border-dark shadow-sm">
                    <i class="bi bi-receipt-cutoff text-primary"></i>
                    <span class="d-none d-md-inline">Pesanan Aktif ({{ $activeOrders->count() }})</span>
                </a>
            @endif
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="container py-3 py-md-4" style="max-width: 1060px;">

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

    <!-- Pesanan Aktif Hari Ini di Meja Ini -->
    @if(isset($activeOrders) && $activeOrders->isNotEmpty())
        <div class="active-order-card d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary rounded-pill px-3 py-2">🧾 Meja #{{ $tableNumber }}</span>
                <div class="small fw-bold">
                    Pesanan terakhir: <span class="text-primary">{{ $activeOrders->first()->invoice_number }}</span>
                    ({{ ucwords(str_replace('_', ' ', $activeOrders->first()->status)) }})
                </div>
            </div>
            <a href="{{ route('customer.order.status', $activeOrders->first()->invoice_number) }}"
               class="btn btn-sm btn-dark rounded-pill fw-bold px-3">
                Cek Status / Bayar →
            </a>
        </div>
    @endif

    <!-- HERO BENTO BANNER -->
    <section class="hero-bento mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <span class="hero-tag mb-2">
                    <i class="bi bi-stars"></i> No Antri-Antri Club
                </span>
                <h1 class="display-6 fw-bolder mb-2">Lapar? Tinggal Tap, Langsung Diantar! 💙🩷</h1>
                <p class="mb-0 opacity-95" style="font-size: 0.92rem; max-width: 520px;">
                    Pilih menu favoritmu untuk <strong>Meja #{{ $tableNumber }}</strong>, tambahkan catatan khusus, lalu bayar praktis via <strong>Tunai</strong> atau <strong>DANA</strong>.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="hero-glass-stat d-inline-flex flex-column align-items-start align-items-md-end">
                    <span class="small fw-semibold">Estimasi Sajian</span>
                    <span class="fs-4 fw-bolder brand-font">⚡ 10 - 15 Menit</span>
                    <span class="badge bg-white text-primary rounded-pill mt-1 fw-bold">Fresh Made to Order</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SEARCH & CATEGORY FILTER -->
    <section class="mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-5">
                <div class="search-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="menuSearchInput" class="form-control xoxo-search" placeholder="Cari ayam geprek, minuman, snack...">
                </div>
            </div>
            <div class="col-12 col-md-7">
                <div class="category-scroll" id="categoryFilterBar">
                    <button type="button" class="cat-pill active" data-category="all">✨ Semua Menu</button>
                    @foreach($categoryList as $cat)
                        @php $catTitle = is_object($cat) ? $cat->name : $cat; @endphp
                        <button type="button" class="cat-pill" data-category="{{ strtolower($catTitle) }}">
                            {{ $catTitle }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- MENU GRID -->
    <section>
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h4 fw-bold mb-0">Menu Pilihan Hari Ini</h2>
            <span class="badge bg-white text-primary border border-2 border-dark rounded-pill px-3 py-1 fw-bold" id="menuCountBadge">
                {{ count($menus) }} Menu
            </span>
        </div>

        <div class="row g-3 g-md-4" id="menuGridContainer">
            @foreach($menus as $item)
                @php
                    $categoryName = is_object($item->category)
                        ? ($item->category->name ?? 'Menu')
                        : ($item->category ?? 'Menu');

                    $isAvailable = $item->is_available ?? true;
                    if ($item->image) {
                        if (\Illuminate\Support\Str::startsWith($item->image, ['http://', 'https://'])) {
                            $imgUrl = $item->image;
                        } elseif (\Illuminate\Support\Str::startsWith($item->image, 'images/')) {
                            $imgUrl = asset($item->image);
                        } else {
                            $imgUrl = asset('storage/' . $item->image);
                        }
                    } else {
                        $imgUrl = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';
                    }
                @endphp
                <div class="col-6 col-md-4 menu-item-col"
                     data-name="{{ strtolower($item->name) }}"
                     data-category="{{ strtolower($categoryName) }}">
                    <article class="menu-card {{ !$isAvailable ? 'sold-out' : '' }}">
                        <div class="menu-img-wrap">
                            <img src="{{ $imgUrl }}" alt="{{ $item->name }}" loading="lazy">
                            <span class="badge-cat">{{ $categoryName }}</span>
                        </div>

                        <div class="menu-body">
                            <div>
                                <h3 class="menu-title">{{ $item->name }}</h3>
                                <p class="menu-desc">{{ $item->description ?? 'Racikan spesial Kedai Makanan XOXO dengan bumbu pilihan.' }}</p>
                            </div>

                            <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top border-1 border-light-subtle">
                                <div class="menu-price">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </div>

                                @if($isAvailable)
                                    <div id="action-slot-{{ $item->id }}">
                                        <button type="button"
                                                class="btn-add-xoxo"
                                                onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ $imgUrl }}')">
                                            <i class="bi bi-plus-lg"></i> Tambah
                                        </button>
                                    </div>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Habis</span>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        <div id="emptySearchState" class="text-center py-5 d-none">
            <div class="display-4 mb-2">🥺🍽️</div>
            <h4 class="fw-bold">Menu yang kamu cari belum ketemu</h4>
            <p class="text-muted small">Coba kata kunci lain atau klik kategori "Semua Menu" ya!</p>
        </div>
    </section>
</main>

<!-- STICKY FLOATING CART BAR -->
<div class="floating-cart-wrap hidden-bar" id="floatingCartWrap">
    <div class="floating-cart-bar" data-bs-toggle="offcanvas" data-bs-target="#checkoutOffcanvas" aria-controls="checkoutOffcanvas">
        <div class="d-flex align-items-center gap-3">
            <div class="cart-count-badge" id="floatingCartCount">0</div>
            <div>
                <div class="fw-bold lh-1" style="font-size: 0.95rem;">Lihat Keranjang</div>
                <small class="text-white-50" id="floatingCartSubtext">Siap di-checkout</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bolder brand-font fs-5 text-white" id="floatingCartTotal">Rp 0</span>
            <i class="bi bi-arrow-right-circle-fill fs-4" style="color: #FF85B3;"></i>
        </div>
    </div>
</div>

<!-- CHECKOUT OFFCANVAS DRAWER -->
<div class="offcanvas offcanvas-end xoxo-offcanvas" tabindex="-1" id="checkoutOffcanvas" aria-labelledby="checkoutOffcanvasLabel">
    <div class="offcanvas-header border-bottom border-2 border-dark px-4 py-3 bg-white">
        <div>
            <h5 class="offcanvas-title fw-bolder brand-font mb-0" id="checkoutOffcanvasLabel">
                🛒 Pesanan Meja #{{ $tableNumber }}
            </h5>
            <small class="text-muted fw-semibold">Cek lagi sebelum dikirim ke dapur</small>
        </div>
        <button type="button" class="btn-close border border-2 border-dark rounded-circle p-2" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body px-4 py-3 d-flex flex-column justify-content-between">
        <form id="checkoutForm"
              action="{{ route('customer.checkout', $qrToken) }}"
              method="POST">
            @csrf

            <!-- Daftar Item di Keranjang -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-uppercase text-muted">Item Dipilih</span>
                    <button type="button" class="btn btn-link btn-sm text-danger fw-bold text-decoration-none p-0" onclick="clearCart()">
                        Kosongkan
                    </button>
                </div>
                <div id="cartItemsContainer"></div>
            </div>

            <!-- Hidden Inputs sesuai Validasi OrderController@checkout -->
            <input type="hidden" name="cart_items" id="cartItemsPayload">
            <input type="hidden" name="notes" id="combinedNotesPayload">

            <!-- Data Pemesan -->
            <div class="cart-item-box mb-3">
                <h6 class="fw-bolder mb-3 text-primary"><i class="bi bi-person-badge me-1"></i> Info Pemesan</h6>
                <div class="row g-2">
                    <div class="col-8">
                        <label class="form-label small fw-bold mb-1">Nama Panggilan *</label>
                        <input type="text" name="customer_name" class="form-control border-2 border-dark rounded-3 fw-semibold" placeholder="Misal: Kak Aya" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold mb-1">No. Meja</label>
                        <input type="text" class="form-control border-2 border-dark rounded-3 fw-bold text-center bg-light" value="#{{ $tableNumber }}" readonly>
                    </div>
                </div>
                <div class="mt-2">
                    <label class="form-label small fw-bold mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" id="generalOrderNote" class="form-control form-control-sm border-2 border-dark rounded-3" placeholder="Misal: Minta alat makan tambahan / saos dipisah" oninput="syncPayload()">
                </div>
            </div>

            <!-- Metode Pembayaran (sesuai in:cash,dana_statis,qris_dana) -->
            <div class="cart-item-box mb-3">
                <h6 class="fw-bolder mb-3 text-primary"><i class="bi bi-wallet2 me-1"></i> Metode Pembayaran</h6>
                <input type="hidden" name="payment_method" id="paymentMethodInput" value="cash">

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <div class="pay-option active text-center" id="opt-cash" onclick="selectPayment('cash')">
                            <div class="fs-4 mb-1">💵</div>
                            <div class="fw-bolder small">Tunai (Cash)</div>
                            <div class="text-muted" style="font-size: 0.7rem;">Bayar di kasir</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pay-option text-center" id="opt-dana" onclick="selectPayment('dana_statis')">
                            <div class="fs-4 mb-1">💙</div>
                            <div class="fw-bolder small">DANA Statis</div>
                            <div class="text-muted" style="font-size: 0.7rem;">Transfer & Upload Bukti</div>
                        </div>
                    </div>
                </div>

                <!-- Info Alur Pembayaran DANA -->
                <div id="danaPaymentPanel" class="dana-box d-none mt-2">
                    <div class="d-flex align-items-center gap-2 text-primary fw-bold small mb-1">
                        <i class="bi bi-info-circle-fill"></i> Info Pembayaran DANA
                    </div>
                    <p class="small mb-0 text-dark">
                        Setelah klik <strong>Kirim Pesanan Sekarang</strong>, kamu akan diarahkan ke halaman invoice untuk melihat nomor DANA tujuan dan mengunggah screenshot bukti transfer.
                    </p>
                </div>
            </div>

            <!-- Rincian Total -->
            <div class="bg-white border-2 border-dark rounded-4 p-3 mb-3">
                <div class="d-flex justify-content-between small fw-semibold text-muted mb-1">
                    <span>Subtotal Menu</span>
                    <span id="summarySubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between small fw-semibold text-muted mb-2">
                    <span>Biaya Layanan</span>
                    <span class="text-primary fw-bold">Gratis</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-2 border-dark">
                    <span class="fw-bolder">Total Bayar</span>
                    <span class="fs-4 fw-bolder brand-font" style="color: var(--xoxo-pink);" id="summaryGrandTotal">Rp 0</span>
                </div>
            </div>

            <button type="submit" class="btn-checkout-submit" id="submitOrderBtn">
                Kirim Pesanan Sekarang 🚀
            </button>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Key keranjang dipisah per token meja agar antar meja tidak bentrok di browser yang sama
    const STORAGE_KEY = 'xoxo_cart_{{ $qrToken }}';
    let cart = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function saveCart() {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        renderCartUI();
    }

    function addToCart(id, name, price, image) {
        if (!cart[id]) {
            cart[id] = { id, name, price, image, qty: 1, note: '' };
        } else {
            cart[id].qty += 1;
        }
        saveCart();
    }

    function updateQty(id, delta) {
        if (!cart[id]) return;
        cart[id].qty += delta;
        if (cart[id].qty <= 0) {
            delete cart[id];
        }
        saveCart();
    }

    function updateNote(id, value) {
        if (cart[id]) {
            cart[id].note = value;
            localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
            syncPayload();
        }
    }

    function clearCart() {
        cart = {};
        saveCart();
    }

    function syncPayload() {
        const itemsArray = Object.values(cart);
        document.getElementById('cartItemsPayload').value = JSON.stringify(itemsArray);

        // Gabungkan catatan per-item + catatan umum menjadi satu string 'notes' untuk OrderController
        const itemNotes = itemsArray
            .filter(i => i.note && i.note.trim() !== '')
            .map(i => `${i.name}: ${i.note.trim()}`);

        const generalNote = (document.getElementById('generalOrderNote')?.value || '').trim();
        if (generalNote) {
            itemNotes.push(`Catatan Umum: ${generalNote}`);
        }

        document.getElementById('combinedNotesPayload').value = itemNotes.join(' | ');
    }

    function renderCartUI() {
        const items = Object.values(cart);
        let totalQty = 0;
        let totalPrice = 0;

        items.forEach(item => {
            totalQty += item.qty;
            totalPrice += item.price * item.qty;

            const slot = document.getElementById(`action-slot-${item.id}`);
            if (slot) {
                if (!slot.dataset.originalBtn) {
                    slot.dataset.originalBtn = slot.innerHTML;
                }
                slot.innerHTML = `
                    <div class="qty-stepper">
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                        <span class="qty-val">${item.qty}</span>
                        <button type="button" class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                `;
            }
        });

        document.querySelectorAll('[id^="action-slot-"]').forEach(slot => {
            const menuId = slot.id.replace('action-slot-', '');
            if (!cart[menuId] && slot.dataset.originalBtn) {
                slot.innerHTML = slot.dataset.originalBtn;
            }
        });

        const floatingWrap = document.getElementById('floatingCartWrap');
        if (totalQty > 0) {
            floatingWrap.classList.remove('hidden-bar');
            document.getElementById('floatingCartCount').textContent = totalQty;
            document.getElementById('floatingCartSubtext').textContent = `${items.length} varian menu dipilih`;
            document.getElementById('floatingCartTotal').textContent = formatRupiah(totalPrice);
        } else {
            floatingWrap.classList.add('hidden-bar');
        }

        const container = document.getElementById('cartItemsContainer');
        if (items.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 bg-white border-2 border-dark rounded-4">
                    <div class="fs-2 mb-1">🥡</div>
                    <div class="fw-bold small">Keranjang masih kosong</div>
                    <small class="text-muted">Yuk pilih menu favoritmu dulu!</small>
                </div>
            `;
            document.getElementById('submitOrderBtn').disabled = true;
        } else {
            document.getElementById('submitOrderBtn').disabled = false;
            container.innerHTML = items.map(item => `
                <div class="cart-item-box">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-bold" style="font-size: 0.92rem;">${item.name}</div>
                            <div class="fw-bold small text-primary">${formatRupiah(item.price)}</div>
                        </div>
                        <div class="qty-stepper">
                            <button type="button" class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                            <span class="qty-val">${item.qty}</span>
                            <button type="button" class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                    </div>
                    <input type="text"
                           class="note-input"
                           placeholder="✏️ Catatan item ini: pedas, tanpa bawang, es dikit..."
                           value="${item.note || ''}"
                           oninput="updateNote(${item.id}, this.value)">
                </div>
            `).join('');
        }

        document.getElementById('summarySubtotal').textContent = formatRupiah(totalPrice);
        document.getElementById('summaryGrandTotal').textContent = formatRupiah(totalPrice);
        syncPayload();
    }

    function selectPayment(method) {
        document.getElementById('paymentMethodInput').value = method;
        document.getElementById('opt-cash').classList.toggle('active', method === 'cash');
        document.getElementById('opt-dana').classList.toggle('active', method === 'dana_statis');

        const danaPanel = document.getElementById('danaPaymentPanel');
        danaPanel.classList.toggle('d-none', method !== 'dana_statis');
    }

    // Filter Kategori & Live Search
    let activeCategory = 'all';
    const searchInput = document.getElementById('menuSearchInput');
    const catButtons = document.querySelectorAll('.cat-pill');
    const menuCols = document.querySelectorAll('.menu-item-col');

    function filterMenus() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        menuCols.forEach(col => {
            const name = col.dataset.name;
            const category = col.dataset.category;
            const matchCat = (activeCategory === 'all' || category === activeCategory);
            const matchText = name.includes(keyword);

            if (matchCat && matchText) {
                col.classList.remove('d-none');
                visibleCount++;
            } else {
                col.classList.add('d-none');
            }
        });

        document.getElementById('menuCountBadge').textContent = `${visibleCount} Menu`;
        document.getElementById('emptySearchState').classList.toggle('d-none', visibleCount > 0);
    }

    catButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            catButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCategory = btn.dataset.category;
            filterMenus();
        });
    });

    searchInput.addEventListener('input', filterMenus);

    // Pastikan payload ter-update sebelum form di-submit dan bersihkan keranjang meja ini
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        syncPayload();
        const itemsArray = Object.values(cart);
        if (itemsArray.length === 0) {
            e.preventDefault();
            alert('Keranjang pesanan masih kosong.');
            return;
        }
        const btn = document.getElementById('submitOrderBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim Pesanan...';
        localStorage.removeItem(STORAGE_KEY);
    });

    document.addEventListener('DOMContentLoaded', renderCartUI);
</script>
</body>
</html>