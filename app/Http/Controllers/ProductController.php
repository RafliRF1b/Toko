<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('category');

    // Pencarian nama / kode (dari modul)
    if ($request->filled('search')) {
        $keyword = $request->search;
        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('code', 'like', "%{$keyword}%");
        });
    }

    // Filter kategori (dari modul)
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // LATIHAN 1: filter status stok
    if ($request->filled('stock_status')) {
        if ($request->stock_status === 'habis') {
            $query->where('stock', 0);
        } elseif ($request->stock_status === 'menipis') {
            $query->where('stock', '>', 0)->where('stock', '<', 10);
        }
    }

    // LATIHAN 2: jumlah data per halaman (hanya 10/25/50 yang diizinkan)
    $perPage = in_array((int) $request->per_page, [10, 25, 50], true)
        ? (int) $request->per_page
        : 10;

    $products = $query->latest()->paginate($perPage)->withQueryString();
    $categories = Category::orderBy('name')->get();

    return view('master-data.product.index', compact('products', 'categories'));
}

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('master-data.product.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
{
    $product->load(['transactionDetails.transaction']);

    $totalTerjual = $product->transactionDetails->sum('qty');

    $riwayat = $product->transactionDetails()
        ->with('transaction')
        ->latest()
        ->take(10)
        ->get();

    // LATIHAN 2: 5 hari dengan penjualan tertinggi untuk produk ini
    $penjualanPerHari = $product->transactionDetails()
        ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
        ->selectRaw('DATE(transactions.created_at) as tanggal,
                     SUM(transaction_details.qty) as total_qty,
                     SUM(transaction_details.subtotal) as total_omzet')
        ->groupBy('tanggal')
        ->orderByDesc('total_qty')
        ->orderByDesc('tanggal')
        ->limit(5)
        ->get();

    return view('master-data.product.show',
        compact('product', 'totalTerjual', 'riwayat', 'penjualanPerHari'));
}

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('master-data.product.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
