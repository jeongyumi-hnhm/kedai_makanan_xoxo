<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Menu: {{ $menu->name }} — Admin Kedai Makanan XOXO</title>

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
            --radius-lg: 16px;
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
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            padding: 28px;
        }

        .xoxo-input, .xoxo-select {
            border: 2px solid var(--xoxo-border);
            border-radius: 14px;
            padding: 11px 14px;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.15s ease;
        }

        .xoxo-input:focus, .xoxo-select:focus {
            border-color: var(--xoxo-pink);
            box-shadow: 3px 3px 0px var(--xoxo-pink);
            outline: none;
        }

        .preview-box {
            border: 2px solid var(--xoxo-border);
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            border-radius: var(--radius-lg);
            aspect-ratio: 4 / 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-xoxo-submit {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.92rem;
            padding: 10px 24px;
        }

        .btn-xoxo-submit:hover {
            color: #FFFFFF;
            opacity: 0.94;
            transform: translate(-1px, -1px);
        }

        .btn-xoxo-outline {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.88rem;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-xoxo-outline:hover {
            background: var(--xoxo-pink-soft);
            color: var(--xoxo-ink);
        }
    </style>
</head>
<body>

@php
    $categoryOptions = isset($categories) && count($categories) > 0
        ? $categories
        : \App\Models\Category::all();

    $currentImage = $menu->image
        ? (\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])
            ? $menu->image
            : (\Illuminate\Support\Str::startsWith($menu->image, 'images/') ? asset($menu->image) : asset('storage/' . $menu->image)))
        : null;
@endphp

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
            </div>
        </div>

        <a href="{{ route('admin.menus.index') }}" class="btn btn-xoxo-outline">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</nav>

<main class="container py-4" style="max-width: 860px;">

    @if($errors->any())
        <div class="alert alert-danger border-2 border-dark rounded-4 fw-bold small shadow-sm mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bento-card">
        <div class="mb-4 pb-3 border-bottom border-2 border-dark d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="badge rounded-pill px-3 py-1 fw-bold border border-dark mb-2" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                    ✏️ Perbarui Data Menu
                </span>
                <h1 class="h3 fw-bolder mb-0">Edit Menu: {{ $menu->name }}</h1>
            </div>
        </div>

        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Kolom Kiri: Input Form -->
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold">Nama Menu *</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $menu->name) }}"
                               class="form-control xoxo-input"
                               required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="category_id" class="form-label small fw-bold">Kategori *</label>
                            <select id="category_id" name="category_id" class="form-select xoxo-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categoryOptions as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <label for="price" class="form-label small fw-bold">Harga (Rp) *</label>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', (int) $menu->price) }}"
                                   min="0"
                                   step="500"
                                   class="form-control xoxo-input"
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-bold">Deskripsi Singkat</label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  class="form-control xoxo-input"
                                  placeholder="Jelaskan komposisi atau rasa menu...">{{ old('description', $menu->description) }}</textarea>
                    </div>

                    <div class="p-3 rounded-4 border-2 border-dark" style="background: var(--xoxo-pink-soft);">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input border-dark"
                                   type="checkbox"
                                   role="switch"
                                   id="is_available"
                                   name="is_available"
                                   value="1"
                                   {{ old('is_available', $menu->is_available) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold small text-dark" for="is_available">
                                Menu Tersedia (Aktif di katalog pelanggan)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Preview & Ganti Gambar -->
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Foto Produk Menu</label>
                    <div class="preview-box mb-3" id="imagePreviewContainer">
                        @if($currentImage)
                            <img src="{{ $currentImage }}" alt="{{ $menu->name }}">
                        @else
                            <i class="bi bi-image display-4 text-primary mb-2"></i>
                            <span class="small fw-bold text-dark">Belum Ada Foto</span>
                        @endif
                    </div>

                    <input type="file"
                           name="image"
                           id="imageInput"
                           accept="image/png,image/jpeg,image/jpg,image/webp"
                           class="form-control xoxo-input form-control-sm">
                    <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                        Kosongkan jika tidak ingin mengganti foto yang sudah ada.
                    </small>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-2 border-dark">
                <a href="{{ route('admin.menus.index') }}" class="btn btn-xoxo-outline">Batal</a>
                <button type="submit" class="btn btn-xoxo-submit">
                    <i class="bi bi-save2-fill me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const box = document.getElementById('imagePreviewContainer');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                box.innerHTML = `<img src="${ev.target.result}" alt="Preview Menu Baru">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>