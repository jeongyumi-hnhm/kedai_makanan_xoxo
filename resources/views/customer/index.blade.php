<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Kedai Makanan XOXO</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 pb-28">

    <!-- Header -->
    <header class="bg-rose-500 text-white p-4 shadow-md sticky top-0 z-30">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wide">Kedai Makanan XOXO</h1>
            <span class="text-xs bg-rose-700 px-3 py-1 rounded-full">Self-Order</span>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-4">
        <!-- Form Pemesanan -->
        <form action="{{ route('order.store') }}" method="POST" id="orderForm">
            @csrf

            <!-- Identitas Pelanggan -->
            <div class="bg-white p-4 rounded-xl shadow-sm mb-6 border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1 text-gray-700">Nama Pemesan</label>
                    <input type="text" name="nama_pelanggan" required placeholder="Contoh: Rian"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1 text-gray-700">Nomor Meja</label>
                    <input type="text" name="nomor_meja" required placeholder="Contoh: 05"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>
            </div>

            <!-- Daftar Menu per Kategori -->
            @foreach($menus as $kategori => $items)
                <h2 class="text-lg font-bold capitalize text-gray-700 mt-6 mb-3 border-b pb-1">{{ $kategori }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($items as $menu)
                        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 items-center">
                            <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                @if($menu->foto)
                                    <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">No Image</div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-800 text-sm">{{ $menu->nama_menu }}</h3>
                                <p class="text-xs text-gray-500 mb-2">{{ $menu->deskripsi ?? 'Pilihan lezat favorit pengunjung' }}</p>
                                <span class="text-rose-600 font-bold text-sm">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <!-- Counter Tambah Menu -->
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="ubahJumlah({{ $menu->id }}, -1)" class="w-7 h-7 bg-gray-100 rounded-full font-bold text-gray-600 hover:bg-gray-200">-</button>
                                <span id="qty-{{ $menu->id }}" class="text-sm font-semibold w-4 text-center">0</span>
                                <button type="button" onclick="ubahJumlah({{ $menu->id }}, 1)" class="w-7 h-7 bg-rose-500 text-white rounded-full font-bold hover:bg-rose-600">+</button>
                                <input type="hidden" name="items[{{ $menu->id }}][menu_id]" value="{{ $menu->id }}">
                                <input type="hidden" name="items[{{ $menu->id }}][jumlah]" id="input-{{ $menu->id }}" value="0" data-harga="{{ $menu->harga }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <!-- Pilihan Metode Pembayaran -->
            <div class="bg-white p-4 rounded-xl shadow-sm mt-6 border border-gray-100">
                <h3 class="font-semibold text-sm mb-3 text-gray-700">Metode Pembayaran</h3>
                <div class="grid grid-cols-2 gap-3">
                    <label class="border rounded-lg p-3 flex items-center gap-3 cursor-pointer hover:border-rose-400">
                        <input type="radio" name="metode_pembayaran" value="cash" checked class="text-rose-500 focus:ring-rose-400">
                        <div>
                            <p class="text-sm font-bold">Tunai / Cash</p>
                            <p class="text-xs text-gray-500">Bayar langsung di kasir</p>
                        </div>
                    </label>
                    <label class="border rounded-lg p-3 flex items-center gap-3 cursor-pointer hover:border-rose-400">
                        <input type="radio" name="metode_pembayaran" value="dana_statis" class="text-rose-500 focus:ring-rose-400">
                        <div>
                            <p class="text-sm font-bold">QR DANA Statis</p>
                            <p class="text-xs text-gray-500">Scan QR & upload bukti</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Floating Bottom Bar Total & Checkout -->
            <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 shadow-lg z-20">
                <div class="max-w-4xl mx-auto flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-500">Total Tagihan:</p>
                        <p class="text-lg font-bold text-rose-600" id="totalDisplay">Rp 0</p>
                    </div>
                    <button type="submit" id="btnPesan" disabled
                        class="bg-gray-400 text-white px-6 py-2 rounded-lg font-semibold text-sm cursor-not-allowed transition duration-200">
                        Pesan Sekarang
                    </button>
                </div>
            </div>
        </form>
    </main>

    <!-- JavaScript Interaksi Keranjang Belanja Sederhana -->
    <script>
        function ubahJumlah(menuId, delta) {
            const input = document.getElementById('input-' + menuId);
            const qtyDisplay = document.getElementById('qty-' + menuId);
            let current = parseInt(input.value) || 0;
            current = Math.max(0, current + delta);
            input.value = current;
            qtyDisplay.innerText = current;

            hitungTotal();
        }

        function hitungTotal() {
            const inputs = document.querySelectorAll('input[id^="input-"]');
            let total = 0;
            let totalQty = 0;

            inputs.forEach(el => {
                const qty = parseInt(el.value) || 0;
                const harga = parseInt(el.dataset.harga) || 0;
                total += qty * harga;
                totalQty += qty;
            });

            document.getElementById('totalDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
            
            const btnPesan = document.getElementById('btnPesan');
            if (totalQty > 0) {
                btnPesan.disabled = false;
                btnPesan.className = 'bg-rose-500 hover:bg-rose-600 text-white px-6 py-2 rounded-lg font-semibold text-sm cursor-pointer transition duration-200';
            } else {
                btnPesan.disabled = true;
                btnPesan.className = 'bg-gray-400 text-white px-6 py-2 rounded-lg font-semibold text-sm cursor-not-allowed transition duration-200';
            }
        }
    </script>
</body>
</html>