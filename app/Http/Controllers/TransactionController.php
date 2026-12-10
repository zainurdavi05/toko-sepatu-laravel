<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $request->quantity) {
            return back()->withErrors([
                'quantity_error' => 'Stok tidak mencukupi! Sisa stok saat ini: ' . $product->stok,
            ])->withInput();
        }

        DB::transaction(function () use ($request, $product) {
            $subtotal = $product->harga * $request->quantity;
            $nomorNota = 'TRX' . strtoupper(uniqid());

            $transaction = Transaction::create([
                'nomor_nota' => $nomorNota,
                'total_harga' => $subtotal,
            ]);

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stok', $request->quantity);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan dan stok produk telah diperbarui.');
    }

    public function history()
    {
        $history = Transaction::with('details.product')->latest()->get();

        return view('transactions.history', compact('history'));
    }
}