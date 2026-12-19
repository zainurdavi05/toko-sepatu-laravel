<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Toko Sepatu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gray-50">
    @include('navbar')

    @php
        $threshold = $threshold ?? 5;
        $filter = $filter ?? request('filter');
        $lowStockCount = $lowStockCount ?? $products->where('stok', '<=', $threshold)->count();
    @endphp

    <div class="p-4">
        @if (session('success'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($lowStockCount > 0)
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900">
                <div>
                    <span class="font-semibold">Peringatan Stok Menipis:</span>
                    Ada <strong>{{ $lowStockCount }}</strong> item dengan stok &le; {{ $threshold }}.
                </div>
                @if ($filter !== 'low_stock')
                    <a href="{{ route('products.index', ['filter' => 'low_stock']) }}" class="rounded bg-amber-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-amber-700">
                        Lihat Item Menipis
                    </a>
                @endif
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-2 mb-5">
            <a href="{{ route('products.create') }}" class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded font-medium transition">
                Tambah Item
            </a>

            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 rounded font-medium transition {{ $filter !== 'low_stock' ? 'bg-gray-800 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-100' }}">
                Semua
            </a>

            <a href="{{ route('products.index', ['filter' => 'low_stock']) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded font-medium transition {{ $filter === 'low_stock' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-900 hover:bg-amber-200' }}">
                <span>Stok Menipis</span>
                <span class="rounded-full bg-white/90 px-2 py-0.5 text-xs font-bold text-amber-900">{{ $lowStockCount }}</span>
            </a>

            <a href="{{ route('products.pdf', $filter === 'low_stock' ? ['filter' => 'low_stock'] : []) }}" class="inline-flex items-center gap-1 bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">
                <span class="material-icons text-sm">picture_as_pdf</span>
                <span>{{ $filter === 'low_stock' ? 'PDF Stok Menipis' : 'Simpan sebagai PDF' }}</span>
            </a>
        </div>

        <table class="w-full border-collapse border border-gray-300 bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 p-2 text-left">Nama Barang</th>
                    <th class="border border-gray-300 p-2 text-left">Harga</th>
                    <th class="border border-gray-300 p-2 text-left">Stok</th>
                    <th class="border border-gray-300 p-2 text-left">Deskripsi</th>
                    <th class="border border-gray-300 p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr class="{{ $p->stok <= $threshold ? 'bg-red-50/60' : '' }}">
                        <td class="border border-gray-300 p-2">{{ $p->nama_barang }}</td>
                        <td class="border border-gray-300 p-2">{{ $p->harga }}</td>
                        <td class="border border-gray-300 p-2">
                            <div class="flex items-center gap-2">
                                <span>{{ $p->stok }}</span>
                                @if ((int) $p->stok === 0)
                                    <span class="rounded bg-red-600 px-2 py-0.5 text-xs font-semibold text-white">Habis</span>
                                @elseif ($p->stok <= $threshold)
                                    <span class="rounded bg-amber-500 px-2 py-0.5 text-xs font-semibold text-white">Stok Menipis</span>
                                @endif
                            </div>
                        </td>
                        <td class="border border-gray-300 p-2">{{ $p->deskripsi }}</td>
                        <td class="border border-gray-300 p-2 text-center">
                            <div class="flex items-center justify-center gap-3">
                                <button type="button" onclick='toggleEdit(@json($p))' class="text-green-600 font-medium">
                                    Edit
                                </button>
                                <button type="button" onclick="confirmDelete({{ $p->id }})" class="text-red-600 font-medium">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border border-gray-300 p-4 text-center text-gray-500">
                            {{ $filter === 'low_stock' ? 'Tidak ada produk dengan stok menipis.' : 'Belum ada data produk.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Form Tersembunyi untuk Delete -->
    <form id="formDelete" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Modal Edit Item -->
    <div id="modalEditItem" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Edit Item</h2>

            <form id="formEdit" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-1 font-medium">Nama Barang</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Harga</label>
                    <input type="number" id="edit_harga" name="harga" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Stok</label>
                    <input type="number" id="edit_stok" name="stok" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="w-full border p-2 rounded" required></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded">
                        Batal
                    </button>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleEdit(item) {
            const modal = document.getElementById('modalEditItem');
            const form = document.getElementById('formEdit');

            form.action = '/products/' + item.id;

            document.getElementById('edit_nama_barang').value = item.nama_barang;
            document.getElementById('edit_harga').value = item.harga;
            document.getElementById('edit_stok').value = item.stok;
            document.getElementById('edit_deskripsi').value = item.deskripsi;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('modalEditItem');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function confirmDelete(id) {
            if (confirm('Yakin ingin menghapus item ini?')) {
                const form = document.getElementById('formDelete');
                form.action = '/products/' + id;
                form.submit();
            }
        }
    </script>
</body>
</html>