<nav class="bg-white shadow-sm mb-6">
    <div class="w-full px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <span class="font-bold text-lg text-blue-600 tracking-wide">
                Toko Sepatu
            </span>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('products.index') }}"
                   class="{{ request()->routeIs('products.*') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-500 transition' }} flex items-center gap-1">
                    <span class="material-icons text-base">inventory_2</span>
                    <span>Item</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="{{ request()->routeIs('transactions.index') || request()->routeIs('transactions.store') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-500 transition' }} flex items-center gap-1">
                    <span class="material-icons text-base">receipt_long</span>
                    <span>Transaksi</span>
                </a>

                <a href="{{ route('transactions.history') }}"
                   class="{{ request()->routeIs('transactions.history') ? 'text-blue-600 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-500 transition' }} flex items-center gap-1">
                    <span class="material-icons text-base">history</span>
                    <span>Riwayat</span>
                </a>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit"
                    class="text-gray-600 hover:text-red-500 font-medium text-sm flex items-center gap-1 transition">
                <span class="material-icons text-base">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</nav>