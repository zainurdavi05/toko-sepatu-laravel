<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Toko Sepatu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    @include('navbar')

    <div class="max-w-6xl mx-auto p-6 bg-white rounded shadow-sm mt-6">
        <h2 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">history</span>
            Riwayat Transaksi Penjualan
        </h2>

        @if ($history->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <span class="material-icons text-5xl mb-2">receipt_long</span>
                <p class="text-sm">Belum ada riwayat transaksi yang tercatat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-gray-100 text-gray-800 text-sm">
                            <th class="p-4 border-b">Waktu Transaksi</th>
                            <th class="p-4 border-b">Nomor Nota</th>
                            <th class="p-4 border-b">Item & Quantity</th>
                            <th class="p-4 border-b">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600 divide-y">
                        @foreach ($history as $h)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="p-4 whitespace-nowrap">
                                    {{ $h->created_at->format('d-m-Y H:i') }} WIB
                                </td>
                                <td class="p-4 font-semibold text-blue-600 whitespace-nowrap">
                                    {{ $h->nomor_nota }}
                                </td>
                                <td class="p-4">
                                    <div class="space-y-1.5">
                                        @foreach ($h->details as $detail)
                                            <div class="inline-block bg-amber-100 text-blue-900 px-2.5 py-1 rounded text-xs mr-1">
                                                {{ $detail->product ? $detail->product->nama_barang : 'Produk dihapus' }}
                                                <span class="font-bold">({{ $detail->quantity }}x)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-4 font-semibold text-gray-800 whitespace-nowrap">
                                    Rp {{ number_format($h->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>