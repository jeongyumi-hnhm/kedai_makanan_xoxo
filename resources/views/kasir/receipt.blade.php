<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $order->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', Courier, monospace;
        }
        body {
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }
        .receipt-container {
            width: 320px;
            background: #ffffff;
            padding: 20px;
            border: 1px dashed #cbd5e1;
            font-size: 13px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 3px 0;
            vertical-align: top;
        }
        @media print {
            body { background: white; padding: 0; }
            .receipt-container { border: none; width: 100%; max-width: 58mm; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="receipt-container">
        <div class="text-center">
            <h2 class="bold" style="font-size: 18px; margin-bottom: 2px;">KEDAI MAKANAN XOXO</h2>
            <p style="font-size: 11px;">Jl. Raya Kuliner No. 123</p>
            <p style="font-size: 11px;">WA: 0812-XXXX-XXXX</p>
        </div>

        <div class="divider"></div>

        <table>
            <tr>
                <td>Invoice</td>
                <td class="text-right bold">{{ $order->invoice_number }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="text-right">{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Meja</td>
                <td class="text-right bold">Meja {{ $order->table->table_number ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td class="text-right">{{ $order->customer_name }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="text-right">{{ $order->payment->cashier->name ?? 'Kasir XOXO' }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Daftar Menu -->
        <table>
            @foreach($order->items as $item)
                <tr>
                    <td colspan="2" class="bold">{{ $item->menu->name ?? 'Menu' }}</td>
                </tr>
                <tr>
                    <td>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>

        <div class="divider"></div>

        <!-- Rincian Biaya -->
        <table>
            <tr class="bold">
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Metode</td>
                <td class="text-right">{{ strtoupper(str_replace('_', ' ', $order->payment->payment_method ?? 'CASH')) }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td class="text-right">Rp {{ number_format($order->payment->amount_paid ?? $order->total_price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-right">Rp {{ number_format($order->payment->change ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="text-center" style="font-size: 11px; margin-top: 10px;">
            <p class="bold">Terima Kasih Atas Kunjungan Anda!</p>
            <p>Makanan lezat, hati senang di Kedai XOXO</p>
        </div>

        <div class="text-center no-print" style="margin-top: 20px;">
            <a href="{{ route('kasir.dashboard') }}" style="color: #64748b; text-decoration: none; font-size: 12px;">&larr; Kembali ke Antrean Kasir</a>
        </div>
    </div>

</body>
</html>