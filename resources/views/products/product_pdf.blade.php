<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Toko Sepatu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 0 0 4px 0;
        }
        .subtitle {
            font-size: 11px;
            color: #6b7280;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #e5e7eb;
            font-weight: bold;
            border: 1px solid #9ca3af;
            padding: 8px;
            text-align: left;
        }
        td {
            border: 1px solid #9ca3af;
            padding: 8px;
            vertical-align: top;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">LAPORAN DATA PRODUK - TOKO SEPATU</p>
        <p class="subtitle">Dicetak secara otomatis oleh sistem</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th style="width: 24%;">Nama Barang</th>
                <th style="width: 16%;">Harga</th>
                <th style="width: 10%;" class="text-center">Stok</th>
                <th style="width: 44%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->stok }}</td>
                    <td>{{ $p->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>