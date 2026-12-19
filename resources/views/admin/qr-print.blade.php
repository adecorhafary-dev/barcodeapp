<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>QR Meja {{ $table->table_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 40px; }
        .qr { width: 320px; max-width: 100%; margin: 24px auto; }
        .qr svg { width: 100%; height: auto; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <h1>Kedai Siiteng</h1>
    <h2>Meja {{ $table->table_number }}</h2>
    <div class="qr">{!! $svg !!}</div>
    <p>Scan untuk memesan dari meja ini</p>
    <button onclick="window.print()">Cetak QR Code</button>
</body>
</html>
