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
            margin-bottom: 14px;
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
        .summary {
            margin-bottom: 14px;
            padding: 8px 10px;
            background-color: #fffbeb;
            border: 1px solid #f59e0b;
            font-size: 11px;
            color: #78350f;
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
        .row-low {
            background-color: #fef2f2;
        }
        .text-center {
            text-align: center;
        }
        .badge-danger {
            color: #991b1b;
            font-weight: bold;
        }
        .badge-warning {
            color: #92400e;
            font-weight: bold;
        }
        .badge-ok {
            color: #166534;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $threshold = $threshold ?? 5;
        $filter = $filter ?? request('filter');
        $lowStockCount = $lowStockCount ?? $products->where('stok', '<=', $threshold)->count();
    @endphp

    <div class="header">
        <p class="title">
            {{ $filter === 'low_stock' ? 'LAPORAN STOK MENIPIS - TOKO SEPATU' : 'LAPORAN DATA PRODUK - TOKO SEPATU' }}
        </p>
        <p class="subtitle">Dicetak secara otomatis oleh sistem ({{ now()->format('d/m/Y H:i') }})</p>
    </div>

    <div class="summary">
        <strong>Filter:</strong> {{ $filter === 'low_stock' ? 'Stok Menipis (<= ' . $threshold . ')' : 'Semua Produk' }}
        &nbsp;|&nbsp;
        <strong>Total Ditampilkan:</strong> {{ $products->count() }} item
        &nbsp;|&nbsp;
        <strong>Peringatan Stok Menipis (<= {{ $threshold }}):</strong> {{ $lowStockCount }} item
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th style="width: 22%;">Nama Barang</th>
                <th style="width: 15%;">Harga</th>
                <th style="width: 8%;" class="text-center">Stok</th>
                <th style="width: 13%;" class="text-center">Status</th>
                <th style="width: 36%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $p)
                <tr class="{{ $p->stok <= $threshold ? 'row-low' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->stok }}</td>
                    <td class="text-center">
                        @if ((int) $p->stok === 0)
                            <span class="badge-danger">Habis</span>
                        @elseif ($p->stok <= $threshold)
                            <span class="badge-warning">Stok Menipis</span>
                        @else
                            <span class="badge-ok">Aman</span>
                        @endif
                    </td>
                    <td>{{ $p->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data produk untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>