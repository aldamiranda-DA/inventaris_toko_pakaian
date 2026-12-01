<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductApiController extends Controller
{
    // GET: Menampilkan semua barang
    public function index()
    {
        $products = Product::with(['category', 'location'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil ditampilkan',
            'data' => $products
        ], 200);
    }

    // GET: Menampilkan detail barang
    public function show($id)
    {
        $product = Product::with(['category', 'location'])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail barang berhasil ditampilkan',
            'data' => $product
        ], 200);
    }

    // POST: Menambahkan barang baru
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

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    // PUT: Mengubah data barang
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'code')->ignore($product->id),
            ],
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

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diperbarui',
            'data' => $product
        ], 200);
    }

    // DELETE: Menghapus barang
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus'
        ], 200);
    }
}
