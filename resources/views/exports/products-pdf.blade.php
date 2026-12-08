<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        /* Dompdf hanya mendukung CSS sederhana: tanpa flexbox/grid, tanpa CSS dari CDN */
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px; }
    </style>
</head>
<body>
    <h1>Laporan Data Produk</h1>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th></tr>
        @foreach ($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>{{ $p->stok }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
