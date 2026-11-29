<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Menu - Kedai Makanan XOXO</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-xoxo: #e11d48;
            --primary-hover: #be123c;
            --primary-soft: #ffe4e6;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            padding-bottom: 120px;
        }

        .hero-banner {
            background: linear-gradient(135deg, #e11d48 0%, #9f1239 100%);
            border-radius: 0 0 32px 32px;
            padding: 28px 20px 40px;
            color: white;
            box-shadow: 0 10px 30px -10px rgba(225, 29, 72, 0.4);
            position: relative;
            overflow: hidden;
        }

        .table-pill {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 6px 16px;
            font-weight: 700;
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .category-scroll {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 12px 4px;
            scrollbar-width: none;
        }
        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .btn-category {
            white-space: nowrap;
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            transition: all 0.2s ease;
        }

        .btn-category.active, .btn-category:hover {
            background: var(--primary-xoxo);
            color: white;
            border-color: var(--primary-xoxo);
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25);
        }

        .food-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
        }

        .food-card:hover {
            transform: translateY(-4px);
        }

        .food-image-wrapper {
            position: relative;
            width: 100%;
            height: 160px;
            background-color: #f1f5f9;
            overflow: hidden;
        }

        .food-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-category-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(4px);
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 30px;
        }

        .btn-add-cart {
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary-xoxo);
            font-weight: 700;
            border: none;
            padding: 8px 14px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .btn-add-cart:hover {
            background: var(--primary-xoxo);
            color: white;
        }

        .bottom-cart-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 32px);
            max-width: 600px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 12px 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            color: white;
            z-index: 1050;
            display: none;
            align-items: center;
            justify-content: space-between;
        }

        .cart-count-badge {
            background: var(--primary-xoxo);
            color: white;
            font-size: 0.75rem;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

    <!-- Header Meja Pelanggan -->
    <!-- Header Meja Pelanggan -->
    <header class="hero-banner">
        <div class="container" style="max-width: 760px;">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <!-- Badge Meja (Terkunci sesuai QR untuk Pelanggan) -->
                    <span class="table-pill">
                        <i class="bi bi-geo-alt-fill text-warning"></i>
                        {{ $table->table_number ?? 'Meja 01' }}
                    </span>

                    <!-- Dropdown Pindah Meja HANYA muncul jika Admin / Kasir sedang login -->
                    @auth
                        @if(isset($allTables) && $allTables->count() > 1)
                            <select class="form-select form-select-sm rounded-pill fw-bold text-dark border-0 shadow-sm"
                                    style="width: auto; cursor: pointer;"
                                    onchange="if(this.value) window.location.href = this.value;">
                                @foreach($allTables as $t)
                                    <option value="{{ url('/pesan/' . $t->qr_token) }}" {{ $t->id === $table->id ? 'selected' : '' }}>
                                        [Mode Staf] {{ $t->table_number }} ({{ ucfirst($t->status) }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    @endauth
                </div>
                
                @if (isset($activeOrders) && $activeOrders->isNotEmpty())
                    <a href="{{ route('customer.order.status', $activeOrders->first()->invoice_number) }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-danger">
                        <i class="bi bi-receipt me-1"></i> Pesanan Aktif ({{ $activeOrders->count() }})
                    </a>
                @endif
            </div>

            <h3 class="fw-bold mb-1">Kedai Makanan XOXO</h3>
            <p class="small text-white-50 mb-0">Pilih menu, tulis request Anda, dan konfirmasi pesanan langsung dari meja</p>
        </div>
    </header>

    <div class="container mt-3" style="max-width: 760px;">
        <!-- Kategori Filter -->
        <div class="category-scroll">
            <button class="btn btn-category active" onclick="filterCategory('all', this)">🔥 Semua Menu</button>
            @if(isset($categories) && $categories->isNotEmpty())
                @foreach ($categories as $cat)
                    <button class="btn btn-category" onclick="filterCategory('{{ Str::slug($cat->name) }}', this)">
                        {{ $cat->name }}
                    </button>
                @endforeach
            @endif
        </div>

        <!-- Daftar Menu -->
        <div class="row g-3 mt-1" id="menuContainer">
            @if(isset($menus) && $menus->isNotEmpty())
                @foreach ($menus as $menu)
                    @php
                        $categorySlug = Str::slug($menu->category->name ?? $menu->kategori ?? 'umum');
                        $imagePath = $menu->image ? asset('storage/' . $menu->image) : asset('images/Ayam-Sambal.jpeg');
                    @endphp
                    <div class="col-6 col-md-4 menu-item" data-category="{{ $categorySlug }}">
                        <div class="food-card">
                            <div class="food-image-wrapper">
                                <span class="badge-category-tag">{{ $menu->category->name ?? $menu->kategori ?? 'Menu' }}</span>
                                <img src="{{ $imagePath }}" 
                                     onerror="this.onerror=null; this.src='{{ asset('images/Ayam-Sambal.jpeg') }}';" 
                                     alt="{{ $menu->name }}">
                            </div>
                            <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <h6 class="fw-bold mb-1 text-truncate">{{ $menu->name }}</h6>
                                    <p class="text-muted small mb-2" style="font-size: 0.78rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $menu->description ?? 'Nikmat dan segar disajikan khas Kedai XOXO.' }}
                                    </p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                    <span class="fw-bold text-danger">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    <button type="button" class="btn btn-add-cart" 
                                            onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada menu yang aktif saat ini.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Floating Bar Keranjang (Muncul Saat Item Ditambahkan) -->
    <div class="bottom-cart-bar" id="floatingCart">
        <div class="d-flex align-items-center gap-2">
            <span class="cart-count-badge" id="cartBadge">0</span>
            <div>
                <small class="text-white-50 d-block" style="font-size: 0.72rem;">Total Pesanan</small>
                <strong class="fs-6" id="cartTotalPrice">Rp 0</strong>
            </div>
        </div>
        <button class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow" data-bs-toggle="modal" data-bs-target="#orderModal">
            Lihat Keranjang <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </div>

    <!-- Modal Konfirmasi Pesanan & Form Request -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Keranjang & Request Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <form action="{{ url('/pesan/' . $table->qr_token . '/checkout') }}" method="POST">
                    @csrf
                    <!-- Input JSON Keranjang yang akan diproses controller -->
                    <input type="hidden" name="cart_items" id="cartItemsInput">

                    <div class="modal-body">
                        <!-- List Item Keranjang -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Daftar Item</label>
                            <ul class="list-group list-group-flush border rounded-3 p-2" id="cartList"></ul>
                        </div>
                        
                        <div class="mb-3">
                            <label for="customer_name" class="form-label small fw-bold">Nama Pemesan</label>
                            <input type="text" class="form-control rounded-3" id="customer_name" name="customer_name" placeholder="Contoh: Kak Dinda" required>
                        </div>

                        <!-- Request Khusus / Catatan Pesanan -->
                        <div class="mb-3">
                            <label for="notes" class="form-label small fw-bold">
                                <i class="bi bi-chat-left-dots text-danger me-1"></i> Request Khusus Pesanan
                            </label>
                            <textarea class="form-control rounded-3" id="notes" name="notes" rows="2" 
                                      placeholder="Contoh: Jus sirsak gulanya sedikit aja, yang satu tanpa es batu, sambal dipisah ya kak"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Metode Pembayaran</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="payment_method" id="pay_cash" value="cash" checked>
                                <label class="btn btn-outline-danger w-50 rounded-3 py-2 small fw-bold" for="pay_cash">
                                    💵 Bayar di Kasir
                                </label>

                                <input type="radio" class="btn-check" name="payment_method" id="pay_dana" value="dana_statis">
                                <label class="btn btn-outline-danger w-50 rounded-3 py-2 small fw-bold" for="pay_dana">
                                    📱 QRIS / DANA
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn-danger w-100 py-2 rounded-3 fw-bold shadow">
                            Kirim Pesanan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Keranjang & Kategori -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let cart = {};

        function filterCategory(cat, btn) {
            document.querySelectorAll('.btn-category').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.menu-item').forEach(item => {
                item.style.display = (cat === 'all' || item.dataset.category === cat) ? 'block' : 'none';
            });
        }

        function addToCart(id, name, price) {
            if (cart[id]) {
                cart[id].qty += 1;
            } else {
                cart[id] = { id: id, name: name, price: price, qty: 1 };
            }
            updateCartView();
        }

        function updateQty(id, delta) {
            if (cart[id]) {
                cart[id].qty += delta;
                if (cart[id].qty <= 0) delete cart[id];
            }
            updateCartView();
        }

        function updateCartView() {
            let totalQty = 0;
            let totalPrice = 0;
            let listHtml = '';

            for (let id in cart) {
                totalQty += cart[id].qty;
                let subtotal = cart[id].price * cart[id].qty;
                totalPrice += subtotal;

                listHtml += `
                    <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2">
                        <div>
                            <div class="fw-bold small">${cart[id].name}</div>
                            <small class="text-muted">Rp ${cart[id].price.toLocaleString('id-ID')}</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="updateQty(${id}, -1)">-</button>
                            <span class="fw-bold small">${cart[id].qty}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="updateQty(${id}, 1)">+</button>
                            <span class="fw-bold text-danger ms-2 small">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </div>
                    </li>
                `;
            }

            document.getElementById('cartBadge').innerText = totalQty;
            document.getElementById('cartTotalPrice').innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');
            document.getElementById('cartList').innerHTML = listHtml;
            
            // Simpan data keranjang ke hidden input
            document.getElementById('cartItemsInput').value = JSON.stringify(Object.values(cart));

            // Tampilkan / sembunyikan floating bar
            document.getElementById('floatingCart').style.display = totalQty > 0 ? 'flex' : 'none';
        }
    </script>
</body>
</html>