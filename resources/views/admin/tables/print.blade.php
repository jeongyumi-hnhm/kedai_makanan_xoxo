<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR - Meja {{ $table->table_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: #f1f5f9;
        }
        .table-card {
            width: 320px;
            background: #ffffff;
            border: 2px solid #e11d48;
            border-radius: 20px;
            padding: 30px 24px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .badge-brand {
            background-color: #ffe4e6;
            color: #e11d48;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 5px 14px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .table-num {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 16px 0;
        }
        .qr-wrapper {
            background: white;
            padding: 10px;
            border-radius: 14px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 16px;
        }
        .qr-wrapper img {
            width: 200px;
            height: 200px;
            display: block;
        }
        .instruction {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
            line-height: 1.4;
        }
        @media print {
            body { background: white; }
            .table-card { box-shadow: none; border: 2px solid #000; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="table-card">
        <span class="badge-brand">KEDAI MAKANAN XOXO</span>
        <div class="table-num">MEJA {{ $table->table_number }}</div>
        
        <div class="qr-wrapper">
            <img src="{{ $qrImage }}" alt="QR Code Meja {{ $table->table_number }}">
        </div>

        <p class="instruction">
            <strong>Pindai QR Code</strong> menggunakan kamera ponsel untuk memilih menu dan memesan langsung dari meja.
        </p>
    </div>

</body>
</html>