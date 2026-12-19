<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $threshold = 5;
        $filter = $request->query('filter');

        $query = Product::query();
        if ($filter === 'low_stock') {
            $query->where('stok', '<=', $threshold);
        }

        $products = $query->latest()->get();
        $lowStockCount = Product::where('stok', '<=', $threshold)->count();

        return view('products.index', compact('products', 'lowStockCount', 'threshold', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'required',
        ]);

        Product::create([
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->update([
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Barang berhasil di-update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Download data produk dalam bentuk laporan PDF.
     */
    public function downloadPdf(Request $request)
    {
        $threshold = 5;
        $filter = $request->query('filter');

        $query = Product::query();
        if ($filter === 'low_stock') {
            $query->where('stok', '<=', $threshold);
        }

        $products = $query->latest()->get();
        $lowStockCount = Product::where('stok', '<=', $threshold)->count();
        $filename = $filter === 'low_stock'
            ? 'laporan-stok-menipis-toko-sepatu.pdf'
            : 'laporan-data-produk-toko-sepatu.pdf';

        $pdf = Pdf::loadView('products.product_pdf', compact('products', 'lowStockCount', 'threshold', 'filter'));

        return $pdf->download($filename);
    }
}