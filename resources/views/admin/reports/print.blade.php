<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Kedai Makanan XOXO</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 25px; color: #1e293b; font-size: 13px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0 0 5px 0; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background-color: #f1f5f9; }
        .text-right { text-align: right; }
        .summary-box { float: right; width: 280px; margin-top: 10px; }
        .summary-box td { border: none; padding: 4px 0; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>KEDAI MAKANAN XOXO</h2>
        <p>Laporan Rekapitulasi Penjualan & Transaksi</p>
    </div>
    <div class="info">
        <p><strong>Periode Laporan:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
        <p><strong>Dicetak pada:</strong> {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Waktu Bayar</th>
                <th>Meja</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th class="text-right">Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $index => $pay)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pay->order->invoice_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($pay->paid_at)->format('d/m/Y H:i') }}</td>
                    <td>Meja {{ $pay->order->table->table_number ?? '-' }}</td>
                    <td>{{ $pay->order->customer_name }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $pay->payment_method)) }}</td>
                    <td class="text-right">Rp {{ number_format($pay->amount_due, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada transaksi tercatat pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <table class="summary-box">
        <tr>
            <td><strong>Total Transaksi:</strong></td>
            <td class="text-right">{{ $totalTransactions }} Transaksi</td>
        </tr>
        <tr>
            <td><strong>Total Pendapatan:</strong></td>
            <td class="text-right"><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
</body>
</html>