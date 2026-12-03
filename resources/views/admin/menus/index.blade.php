<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Menu — Admin Kedai Makanan XOXO</title>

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

        .menu-thumb {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid var(--xoxo-border);
            background: var(--xoxo-pink-soft);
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
                <a href="{{ route('admin.menus.index') }}" class="nav-pill-link active">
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

    <!-- Header & Tombol Tambah -->
    <div class="bento-card mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <span class="badge rounded-pill px-3 py-1 fw-bold border border-dark mb-2" style="background: var(--xoxo-pink-soft); color: var(--xoxo-pink-dark);">
                    🍔 Katalog Makanan & Minuman
                </span>
                <h1 class="h3 fw-bolder mb-1">Kelola Daftar Menu XOXO</h1>
                <p class="text-muted small mb-0">Atur harga, foto produk, kategori, dan status ketersediaan stok secara instan.</p>
            </div>
            <div class="col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                <input type="text" id="adminMenuSearch" class="form-control border-2 border-dark rounded-pill fw-semibold" style="max-width: 240px;" placeholder="Cari nama menu...">
                <a href="{{ route('admin.menus.create') }}" class="btn btn-xoxo-blue d-inline-flex align-items-center">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Menu Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Menu -->
    <div class="bento-card">
        <div class="table-responsive rounded-4 border border-2 border-dark">
            <table class="table xoxo-table mb-0" id="adminMenuTable">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Menu & Deskripsi</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($menus) && $menus->count() > 0)
                        @foreach($menus as $menu)
                            @php
                                $catName = is_object($menu->category) ? ($menu->category->name ?? 'Menu') : ($menu->category ?? 'Menu');
                                $imgUrl = $menu->image
                                    ? (\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])
                                        ? $menu->image
                                        : (\Illuminate\Support\Str::startsWith($menu->image, 'images/') ? asset($menu->image) : asset('storage/' . $menu->image)))
                                    : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=300&q=80';
                            @endphp
                            <tr class="menu-row" data-name="{{ strtolower($menu->name . ' ' . $catName) }}">
                                <td>
                                    <img src="{{ $imgUrl }}" alt="{{ $menu->name }}" class="menu-thumb">
                                </td>
                                <td>
                                    <div class="fw-bolder text-dark">{{ $menu->name }}</div>
                                    <small class="text-muted d-block text-truncate" style="max-width: 280px;">
                                        {{ $menu->description ?? 'Racikan spesial Kedai Makanan XOXO' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 fw-bold border border-dark" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                                        {{ $catName }}
                                    </span>
                                </td>
                                <td class="fw-bolder brand-font" style="color: var(--xoxo-pink); font-size: 1rem;">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.menus.toggle', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($menu->is_available)
                                            <button type="submit" class="btn btn-sm btn-success border-2 border-dark rounded-pill fw-bold px-3" title="Klik untuk tandai habis">
                                                <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-secondary border-2 border-dark rounded-pill fw-bold px-3" title="Klik untuk aktifkan">
                                                <i class="bi bi-slash-circle me-1"></i> Habis
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-light border-2 border-dark rounded-pill fw-bold px-3">
                                            <i class="bi bi-pencil-square text-primary"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger border-2 border-dark rounded-pill fw-bold px-3">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted fw-bold">
                                Belum ada data menu. Klik "Tambah Menu Baru" untuk mulai mengisi katalog.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(method_exists($menus, 'links'))
            <div class="mt-3 d-flex justify-content-end">
                {{ $menus->links() }}
            </div>
        @endif
    </div>
</main>

<script>
    document.getElementById('adminMenuSearch').addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.menu-row').forEach(row => {
            row.classList.toggle('d-none', !row.dataset.name.includes(q));
        });
    });
</script>
</body>
</html>