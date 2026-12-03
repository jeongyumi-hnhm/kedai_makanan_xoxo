<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Meja & QR — Admin Kedai Makanan XOXO</title>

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

        .table-bento-card {
            background: var(--xoxo-surface);
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            overflow: hidden;
            height: 100%;
            transition: transform 0.2s ease;
        }

        .table-bento-card:hover {
            transform: translateY(-3px);
        }

        .table-card-top {
            padding: 16px 18px;
            border-bottom: 2px solid var(--xoxo-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-top.occupied {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, #FECDD3 100%);
        }

        .table-card-top.available {
            background: linear-gradient(135deg, var(--xoxo-blue-soft) 0%, #DCFCE7 100%);
        }

        .btn-xoxo-pink {
            background: var(--xoxo-pink);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.84rem;
            padding: 8px 16px;
        }

        .btn-xoxo-blue {
            background: var(--xoxo-blue);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.84rem;
            padding: 8px 16px;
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
                <a href="{{ route('admin.tables.index') }}" class="nav-pill-link active">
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

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-xoxo-pink">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<main class="container py-4">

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

    <!-- Form Tambah Meja Baru & Generate Token -->
    <div class="bento-card mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6">
                <span class="badge rounded-pill px-3 py-1 fw-bold border border-dark mb-2" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                    📱 Manajemen Meja & QR Self-Order
                </span>
                <h1 class="h3 fw-bolder mb-1">Kelola Meja & Kartu QR</h1>
                <p class="text-muted small mb-0">Tambahkan nomor meja baru, cetak stiker QR Code meja, atau kosongkan status meja yang sudah selesai.</p>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                    <form action="{{ route('admin.tables.store') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="table_number" class="form-control border-2 border-dark rounded-pill fw-bold" style="max-width: 160px;" placeholder="No. Meja (07)" required>
                        <button type="submit" class="btn btn-xoxo-blue text-nowrap">
                            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Meja
                        </button>
                    </form>

                    @if(Route::has('admin.tables.generate_tokens'))
                        <form action="{{ route('admin.tables.generate_tokens') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light border-2 border-dark rounded-pill fw-bold" title="Generate QR token untuk meja yang belum punya token">
                                <i class="bi bi-arrow-repeat text-primary"></i> Sync Token
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Grid Kartu Meja -->
    <div class="row g-4">
        @forelse($tables as $table)
            @php
                $isOccupied = $table->status === 'terisi';
            @endphp
            <div class="col-12 col-sm-6 col-lg-4">
                <article class="table-bento-card">
                    <div class="table-card-top {{ $isOccupied ? 'occupied' : 'available' }}">
                        <div>
                            <h4 class="fw-bolder mb-0">Meja #{{ $table->table_number }}</h4>
                            <small class="text-muted fw-semibold">Token: {{ \Illuminate\Support\Str::limit($table->qr_token ?? '-', 14) }}</small>
                        </div>
                        @if($isOccupied)
                            <span class="badge bg-danger border border-dark rounded-pill px-3 py-2">🔴 Terisi</span>
                        @else
                            <span class="badge bg-success border border-dark rounded-pill px-3 py-2">🟢 Kosong</span>
                        @endif
                    </div>

                    <div class="p-3">
                        <div class="bg-light border border-2 border-dark rounded-4 p-3 text-center mb-3">
                            <i class="bi bi-qr-code display-4 text-dark"></i>
                            <div class="small fw-bold text-primary mt-1">Siap Scan Pelanggan</div>
                            @if(!empty($table->qr_token))
                                <a href="{{ route('customer.menu', $table->qr_token) }}" target="_blank" class="small fw-bold text-decoration-none d-inline-block mt-1">
                                    <i class="bi bi-box-arrow-up-right"></i> Buka Link Order Meja {{ $table->table_number }}
                                </a>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.tables.print', $table->id) }}" target="_blank" class="btn btn-sm btn-xoxo-blue flex-grow-1">
                                <i class="bi bi-printer-fill me-1"></i> Cetak QR
                            </a>

                            @if($isOccupied)
                                <form action="{{ route('admin.tables.reset', $table->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-warning border-2 border-dark rounded-pill fw-bold w-100">
                                        <i class="bi bi-arrow-counterclockwise"></i> Kosongkan
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Hapus Meja #{{ $table->table_number }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger border-2 border-dark rounded-pill fw-bold px-3">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="bento-card text-center py-5">
                    <div class="display-4 mb-2">🪑📱</div>
                    <h4 class="fw-bold">Belum Ada Meja Terdaftar</h4>
                    <p class="text-muted small mb-0">Masukkan nomor meja pada form di atas untuk membuat QR Code pertama.</p>
                </div>
            </div>
        @endforelse
    </div>
</main>
</body>
</html>