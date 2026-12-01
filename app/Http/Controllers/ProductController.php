<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'location'])->latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        $locations = \App\Models\Location::all();

        return view('products.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'prohibited',
            'description' => 'nullable|string',
        ]);

        $validated['stock'] = 0;

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan. Silakan catat stok awal melalui Barang Masuk.');
    }

    public function show(string $id)
    {
        return redirect()->route('products.index');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        $locations = \App\Models\Location::all();

        return view('products.edit', compact('product', 'categories', 'locations'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Data barang berhasil diperbarui. Stok tidak diubah.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stockMovements()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Barang tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
