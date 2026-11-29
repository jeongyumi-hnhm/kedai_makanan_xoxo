<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Kedai XOXO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .status-card {
            width: 100%;
            max-width: 440px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            padding: 32px 24px;
            text-align: center;
        }
        .qris-box {
            background: #fff1f2;
            border: 2px dashed #f43f5e;
            border-radius: 14px;
            padding: 16px;
        }
    </style>
</head>
<body>

<div class="status-card">
    <div class="mb-3">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 3.2rem;"></i>
    </div>
    <h5 class="fw-bold mb-1">Pesanan Berhasil Dikirim!</h5>
    <p class="text-muted small mb-3">No. Invoice: <strong>{{ $order->invoice_number }}</strong></p>

    <div class="bg-light p-3 rounded-3 text-start mb-3">
        <div class="d-flex justify-content-between small text-secondary mb-1">
            <span>Pemesan:</span>
            <strong class="text-dark">{{ $order->customer_name }}</strong>
        </div>
        <div class="d-flex justify-content-between small text-secondary mb-1">
            <span>Nomor Meja:</span>
            <strong class="text-dark">Meja {{ $order->table->table_number }}</strong>
        </div>
        <div class="d-flex justify-content-between small text-secondary">
            <span>Status:</span>
            <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
        </div>
    </div>

    <div class="qris-box mb-4">
        <h6 class="fw-bold text-danger mb-2">Instruksi Pembayaran</h6>
        <p class="small text-muted mb-1">Total Tagihan:</p>
        <h4 class="fw-bold text-dark mb-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h4>
        
        <div class="text-start small text-secondary">
            <p class="mb-1">● <strong>Tunai:</strong> Silakan bayar langsung ke kasir dengan menyebutkan nomor meja atau invoice.</p>
            <p class="mb-0">● <strong>QRIS DANA:</strong> Scan QRIS yang tertera di meja atau minta kode QRIS di kasir.</p>
        </div>
    </div>

    <a href="{{ route('customer.menu', $order->table->qr_token) }}" class="btn btn-outline-secondary w-100 rounded-pill py-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
    </a>
</div>

</body>
</html>