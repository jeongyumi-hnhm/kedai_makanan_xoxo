<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Meja #{{ $table->table_number }} — Kedai Makanan XOXO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Library QRCodeJS ringan agar QR otomatis ter-generate dari URL Ngrok / Domain aktif -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        :root {
            --xoxo-ink: #14162E;
            --xoxo-pink: #FF4D8D;
            --xoxo-pink-soft: #FFE6F0;
            --xoxo-blue: #2563EB;
            --xoxo-blue-soft: #E0F2FE;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F6FB;
            color: var(--xoxo-ink);
            min-height: 100vh;
            padding: 24px 16px;
        }

        h1, h2, h3, h4, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
        }

        .action-bar {
            max-width: 440px;
            margin: 0 auto 20px auto;
            background: #FFFFFF;
            border: 2px solid var(--xoxo-ink);
            border-radius: 999px;
            box-shadow: 3px 3px 0px var(--xoxo-ink);
            padding: 8px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-xoxo-grad {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            border: 2px solid var(--xoxo-ink);
            border-radius: 999px;
            font-weight: 800;
            font-size: 0.85rem;
            padding: 7px 18px;
        }

        .btn-xoxo-grad:hover {
            color: #FFFFFF;
            opacity: 0.94;
        }

        .btn-xoxo-back {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-ink);
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.84rem;
            padding: 7px 14px;
            text-decoration: none;
        }

        /* Kartu Tent-Card QR Meja */
        .qr-tent-card {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 3px solid var(--xoxo-ink);
            border-radius: 28px;
            box-shadow: 6px 6px 0px var(--xoxo-ink);
            overflow: hidden;
            text-align: center;
        }

        .qr-card-header {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, #A855F7 50%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            padding: 24px 20px 20px 20px;
            border-bottom: 3px solid var(--xoxo-ink);
        }

        .brand-pill {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-ink);
            border-radius: 999px;
            padding: 5px 16px;
            font-weight: 800;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }

        .table-number-pill {
            background: var(--xoxo-ink);
            color: #FFFFFF;
            border-radius: 18px;
            padding: 8px 22px;
            font-size: 1.65rem;
            font-weight: 800;
            display: inline-block;
            margin-top: 4px;
        }

        .qr-card-body {
            padding: 26px 24px;
            background: radial-gradient(circle at top right, var(--xoxo-pink-soft), transparent 45%),
                        radial-gradient(circle at bottom left, var(--xoxo-blue-soft), transparent 45%),
                        #FFFFFF;
        }

        .qr-frame {
            background: #FFFFFF;
            border: 3px solid var(--xoxo-ink);
            border-radius: 22px;
            box-shadow: 4px 4px 0px var(--xoxo-pink);
            padding: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .step-strip {
            background: #F8FAFF;
            border: 2px solid var(--xoxo-ink);
            border-radius: 16px;
            padding: 12px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            text-align: left;
        }

        @media print {
            @page {
                size: A5 portrait;
                margin: 10mm;
            }

            body {
                background: #FFFFFF !important;
                padding: 0 !important;
                display: flex;
                align-items: center;
                justify-content: center;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .qr-tent-card {
                box-shadow: none !important;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>

@php
    $orderUrl = $qrUrl ?? route('customer.menu', $table->qr_token);
@endphp

<!-- Toolbar Layar (Hilang saat dicetak) -->
<div class="action-bar no-print">
    <a href="{{ route('admin.tables.index') }}" class="btn-xoxo-back">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <button type="button" onclick="window.print()" class="btn btn-xoxo-grad">
        <i class="bi bi-printer-fill me-1"></i> Cetak Kartu QR
    </button>
</div>

<!-- Kartu Meja Siap Cetak / Scan dari HP -->
<div class="qr-tent-card">
    <div class="qr-card-header">
        <div class="brand-pill brand-font">
            <i class="bi bi-heart-fill text-danger"></i> KEDAI MAKANAN XOXO
        </div>
        <div class="small fw-bold text-uppercase opacity-90">Scan & Order Dari Meja</div>
        <div>
            <span class="table-number-pill brand-font">MEJA #{{ $table->table_number }}</span>
        </div>
    </div>

    <div class="qr-card-body">
        <div class="qr-frame">
            <div id="qrcodeCanvas"></div>
        </div>

        <h5 class="fw-bolder mb-1">Lapar? Scan QR Ini Aja! 📱✨</h5>
        <p class="small text-muted mb-3">
            Arahkan kamera HP atau Google Lens ke kode QR di atas untuk buka menu & pesan langsung tanpa antre.
        </p>

        <div class="step-strip mb-3">
            <div class="mb-1"><span class="text-primary">1.</span> Scan QR & pilih menu favoritmu</div>
            <div class="mb-1"><span class="text-danger">2.</span> Isi nama panggilan & pilih Tunai / DANA</div>
            <div><span class="text-primary">3.</span> Pesanan langsung diantar ke Meja #{{ $table->table_number }}</div>
        </div>

        <div class="small text-muted text-break" style="font-size: 0.68rem;">
            {{ $orderUrl }}
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new QRCode(document.getElementById('qrcodeCanvas'), {
            text: @json($orderUrl),
            width: 210,
            height: 210,
            colorDark: "#14162E",
            colorLight: "#FFFFFF",
            correctLevel: QRCode.CorrectLevel.H
        });
    });
</script>
</body>
</html>