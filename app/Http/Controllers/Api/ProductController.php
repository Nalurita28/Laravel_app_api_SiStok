<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function dashboardSummary() {
        return response()->json([
            'total_items' => \App\Models\Product::count(),
            'total_stock' => \App\Models\Product::sum('stock'),
            'out_of_stock' => \App\Models\Product::where('stock', 0)->count(),
            // Tambahkan baris di bawah ini agar Flutter bisa menampilkan list barang di halaman detail
            'products' => \App\Models\Product::all() 
        ]);
    }

    public function index() {
        return response()->json(Product::all());
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
        ]);
        return Product::create($validated);
    }

    public function show(Product $product) {
        return $product;
    }

    public function update(Request $request, Product $product) {
        $product->update($request->all());
        return $product;
    }

    public function destroy(Product $product) {
        $product->delete();
        return response()->json(['message' => 'Barang dihapus']);
    }
}