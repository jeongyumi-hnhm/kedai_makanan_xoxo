<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Invoice {{ $order->invoice_number }} — Kedai Makanan XOXO</title>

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
            --radius-xl: 26px;
            --radius-lg: 18px;
            --radius-pill: 999px;
            --shadow-pop: 5px 5px 0px #14162E;
            --shadow-pop-sm: 2px 2px 0px #14162E;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--xoxo-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 77, 141, 0.16) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(56, 189, 248, 0.2) 0px, transparent 50%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 22px 22px;
            color: var(--xoxo-ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            padding: 24px 16px 48px 16px;
        }

        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
        }

        .status-wrapper {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .brand-pill-top {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #fff;
            border: 2px solid var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
            border-radius: var(--radius-pill);
            padding: 6px 16px;
            font-weight: 800;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-card {
            background: var(--xoxo-surface);
            border: 2.5px solid var(--xoxo-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-pop);
            overflow: hidden;
        }

        .status-hero {
            background: linear-gradient(125deg, #FF4D8D 0%, #A855F7 50%, #2563EB 100%);
            color: #FFFFFF;
            padding: 26px 24px 22px 24px;
            text-align: center;
            border-bottom: 2.5px solid var(--xoxo-border);
            position: relative;
        }

        .status-icon-bubble {
            width: 64px;
            height: 64px;
            background: #FFFFFF;
            color: var(--xoxo-pink);
            border: 2.5px solid var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            margin-bottom: 12px;
        }

        .invoice-chip {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.5);
            border-radius: var(--radius-pill);
            padding: 4px 14px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .info-bento {
            background: #F8FAFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            padding: 14px 16px;
        }

        .status-badge-pop {
            border: 1.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            padding: 4px 12px;
            font-size: 0.74rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .pay-instruction-box {
            background: linear-gradient(135deg, var(--xoxo-pink-soft) 0%, var(--xoxo-blue-soft) 100%);
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-pop-sm);
            padding: 18px;
        }

        .dana-account-card {
            background: #FFFFFF;
            border: 2px dashed var(--xoxo-blue);
            border-radius: 14px;
            padding: 12px 14px;
        }

        .btn-copy-mini {
            background: var(--xoxo-blue-soft);
            color: var(--xoxo-blue);
            border: 1.5px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            font-size: 0.74rem;
            font-weight: 800;
            padding: 4px 10px;
            cursor: pointer;
        }

        .btn-copy-mini:active {
            transform: scale(0.95);
        }

        .btn-xoxo-primary {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-border);
            border-radius: var(--radius-pill);
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 0.92rem;
            padding: 11px 20px;
            width: 100%;
            transition: all 0.15s ease;
        }

        .btn-xoxo-primary:hover {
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
            font-size: 0.9rem;
            padding: 11px 20px;
            width: 100%;
            transition: all 0.15s ease;
        }

        .btn-xoxo-outline:hover {
            background: var(--xoxo-pink-soft);
            color: var(--xoxo-ink);
            transform: translate(-1px, -1px);
        }

        .proof-preview-img {
            max-height: 180px;
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid var(--xoxo-border);
        }
    </style>
</head>
<body>

@php
    $statusMap = [
        'menunggu_pembayaran' => [
            'label' => 'Menunggu Pembayaran',
            'bg'    => '#FEF08A',
            'color' => '#854D0E',
            'icon'  => 'bi-hourglass-split',
            'title' => 'Pesanan Berhasil Dikirim! 🎉',
            'sub'   => 'Yuk selesaikan pembayaran biar langsung dimasak.',
        ],
        'menunggu_verifikasi' => [
            'label' => 'Menunggu Verifikasi Kasir',
            'bg'    => '#BAE6FD',
            'color' => '#075985',
            'icon'  => 'bi-shield-check',
            'title' => 'Bukti Bayar Terkirim! 💙',
            'sub'   => 'Kasir sedang mengecek bukti transfer DANA kamu.',
        ],
        'diproses' => [
            'label' => 'Sedang Dimasak',
            'bg'    => '#FBCFE8',
            'color' => '#9D174D',
            'icon'  => 'bi-fire',
            'title' => 'Pesanan Lagi Dimasak! 🔥',
            'sub'   => 'Duduk santai ya, pesananmu segera meluncur ke meja.',
        ],
        'lunas' => [
            'label' => 'Lunas • Diproses',
            'bg'    => '#BBF7D0',
            'color' => '#166534',
            'icon'  => 'bi-patch-check-fill',
            'title' => 'Pembayaran Diterima! ✨',
            'sub'   => 'Terima kasih! Pesananmu sedang disiapkan dapur.',
        ],
        'selesai' => [
            'label' => 'Pesanan Selesai',
            'bg'    => '#BBF7D0',
            'color' => '#166534',
            'icon'  => 'bi-emoji-heart-eyes-fill',
            'title' => 'Selamat Menikmati! 🩷💙',
            'sub'   => 'Terima kasih sudah jajan di Kedai Makanan XOXO.',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'bg'    => '#FECACA',
            'color' => '#991B1B',
            'icon'  => 'bi-x-circle-fill',
            'title' => 'Pesanan Dibatalkan',
            'sub'   => 'Hubungi kasir jika ada kendala pada pesananmu.',
        ],
    ];

    $currentStatus = $statusMap[$order->status] ?? [
        'label' => ucwords(str_replace('_', ' ', $order->status)),
        'bg'    => '#E0F2FE',
        'color' => '#1E40AF',
        'icon'  => 'bi-receipt',
        'title' => 'Detail Pesanan Kamu',
        'sub'   => 'Pantau status pesananmu di halaman ini.',
    ];

    $isDana = in_array($order->payment_method, ['dana_statis', 'qris_dana']);
@endphp

<div class="status-wrapper">

    <!-- Top Brand Pill -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="brand-pill-top brand-font">
            <i class="bi bi-heart-fill"></i> KEDAI XOXO
        </span>
        <button type="button" onclick="window.location.reload()" class="btn btn-sm bg-white border-2 border-dark rounded-pill fw-bold px-3 shadow-sm">
            <i class="bi bi-arrow-clockwise text-primary"></i> Cek Update
        </button>
    </div>

    <!-- Alert Feedback Laravel -->
    @if(session('success'))
        <div class="alert alert-success border-2 border-dark rounded-4 fw-bold small shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-2 border-dark rounded-4 fw-bold small shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-2 border-dark rounded-4 fw-bold small shadow-sm mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MAIN INVOICE CARD -->
    <div class="status-card">
        <!-- Header Banner -->
        <div class="status-hero">
            <div class="status-icon-bubble">
                <i class="bi {{ $currentStatus['icon'] }}"></i>
            </div>
            <h4 class="fw-bolder mb-1">{{ $currentStatus['title'] }}</h4>
            <p class="small opacity-95 mb-3">{{ $currentStatus['sub'] }}</p>

            <div class="invoice-chip" onclick="copyText('{{ $order->invoice_number }}', 'Invoice disalin!')">
                <i class="bi bi-hash"></i>
                <span>{{ $order->invoice_number }}</span>
                <i class="bi bi-copy ms-1"></i>
            </div>
        </div>

        <div class="p-4">
            <!-- Info Pelanggan & Status -->
            <div class="info-bento mb-3">
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted fw-semibold">Pemesan</span>
                    <strong class="text-dark">{{ $order->customer_name }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted fw-semibold">Nomor Meja</span>
                    <span class="badge bg-primary rounded-pill px-3">Meja #{{ $order->table->table_number }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted fw-semibold">Metode Bayar</span>
                    <strong class="text-primary">
                        {{ $isDana ? '💙 DANA / QRIS Statis' : '💵 Tunai (Cash)' }}
                    </strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small pt-2 border-top border-1 border-secondary-subtle">
                    <span class="text-muted fw-semibold">Status</span>
                    <span class="status-badge-pop" style="background: {{ $currentStatus['bg'] }}; color: {{ $currentStatus['color'] }};">
                        <i class="bi {{ $currentStatus['icon'] }}"></i> {{ $currentStatus['label'] }}
                    </span>
                </div>
            </div>

            <!-- Rincian Menu yang Dipesan -->
            @if($order->items && $order->items->isNotEmpty())
                <div class="info-bento mb-3">
                    <div class="fw-bolder small text-uppercase text-muted mb-2">
                        <i class="bi bi-bag-heart-fill text-danger me-1"></i> Rincian Menu
                    </div>
                    @foreach($order->items as $item)
                        <div class="d-flex justify-content-between align-items-center small py-1 {{ !$loop->last ? 'border-bottom border-light-subtle' : '' }}">
                            <div>
                                <span class="fw-bold text-dark">{{ $item->menu->name ?? 'Menu' }}</span>
                                <span class="badge bg-light text-dark border ms-1">x{{ $item->quantity }}</span>
                            </div>
                            <span class="fw-bold text-primary">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    @if(!empty($order->notes))
                        <div class="mt-2 pt-2 border-top border-dashed small text-muted">
                            <i class="bi bi-pencil-square text-primary me-1"></i>
                            <strong>Catatan:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- Instruksi & Upload Bukti Pembayaran -->
            <div class="pay-instruction-box mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small fw-bold text-uppercase" style="color: var(--xoxo-pink-dark);">Total Tagihan</span>
                    <span class="badge bg-white text-dark border border-dark rounded-pill">Termasuk Pajak</span>
                </div>
                <h2 class="fw-bolder brand-font mb-3" style="color: var(--xoxo-blue);">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </h2>

                @if($isDana)
                    <!-- Mode DANA Statis / QRIS -->
                    <div class="dana-account-card mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-muted">Transfer DANA a.n. Kedai XOXO</span>
                            <button type="button" class="btn-copy-mini" onclick="copyText('081234567890', 'Nomor DANA disalin!')">
                                <i class="bi bi-copy"></i> Salin No.
                            </button>
                        </div>
                        <div class="fs-5 fw-bolder brand-font text-primary">0812-3456-7890</div>
                        <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                            Atau scan QRIS DANA yang tersedia di meja / meja kasir.
                        </small>
                    </div>

                    @if($order->payment_proof)
                        <div class="mb-3 text-center">
                            <div class="small fw-bold text-success mb-2">
                                <i class="bi bi-image-fill me-1"></i> Bukti Pembayaran Terunggah:
                            </div>
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer DANA" class="proof-preview-img">
                        </div>
                    @endif

                    @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']))
                        <form action="{{ route('customer.upload.proof', $order->invoice_number) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label class="form-label small fw-bold text-dark mb-1">
                                {{ $order->payment_proof ? 'Ganti Bukti Transfer (JPG/PNG, maks 3MB)' : 'Upload Screenshot Bukti Transfer DANA *' }}
                            </label>
                            <div class="input-group input-group-sm mb-2">
                                <input type="file" name="payment_proof" accept="image/png,image/jpeg,image/jpg" class="form-control border-2 border-dark rounded-start-3" required>
                            </div>
                            <button type="submit" class="btn-xoxo-primary">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i>
                                {{ $order->payment_proof ? 'Perbarui Bukti Bayar' : 'Kirim Bukti Pembayaran' }}
                            </button>
                        </form>
                    @endif
                @else
                    <!-- Mode Tunai (Cash) -->
                    <div class="bg-white border border-2 border-dark rounded-4 p-3 small text-dark">
                        <div class="fw-bold text-primary mb-1"><i class="bi bi-cash-coin me-1"></i> Cara Bayar Tunai:</div>
                        Tunjukkan nomor invoice <strong>{{ $order->invoice_number }}</strong> atau sebutkan <strong>Meja #{{ $order->table->table_number }}</strong> di meja kasir untuk menyelesaikan pembayaran.
                    </div>
                @endif
            </div>

            <!-- Tombol Kembali ke Menu -->
            <a href="{{ route('customer.menu', $order->table->qr_token) }}" class="btn btn-xoxo-outline">
                <i class="bi bi-plus-circle me-1 text-danger"></i> Pesan Menu Tambahan
            </a>
        </div>
    </div>
</div>

<script>
    function copyText(text, msg) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                alert(msg + ' (' + text + ')');
            });
        }
    }
</script>
</body>
</html>