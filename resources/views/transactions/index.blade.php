<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Toko Sepatu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    @include('navbar')

    <div class="max-w-xl mx-auto p-6 bg-white rounded shadow-sm mt-6">
        <h1 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
            <span class="material-icons">shopping_cart</span>
            Input Transaksi
        </h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded text-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('quantity_error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded text-sm mb-4">
                {{ session('quantity_error') }}
            </div>
        @endif

        @error('quantity_error')
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded text-sm mb-4">
                {{ $message }}
            </div>
        @enderror

        @if ($errors->any() && !$errors->has('quantity_error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded text-sm mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <label for="product_id" class="block text-gray-800 font-medium mb-1">Pilih Item</label>
            <select name="product_id" id="product_id" class="w-full border px-3 py-2 mb-4 rounded bg-amber-100 focus:bg-white" required>
                <option value="">-- Pilih Item --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_barang }} (Stok: {{ $p->stok }}) - Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>

            <label for="quantity" class="block text-gray-800 font-medium mb-1">Quantity</label>
            <input type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}" class="w-full border px-3 py-2 mb-4 rounded bg-amber-100 focus:bg-white" required>

            <button type="submit" class="bg-blue-600 hover:bg-emerald-700 text-white w-full py-2.5 rounded font-medium flex items-center justify-center gap-2 transition">
                <span class="material-icons text-lg">save</span>
                Simpan Transaksi
            </button>
        </form>
    </div>
</body>
</html>