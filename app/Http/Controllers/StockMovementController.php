<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index()
    {
        $stockMovements = StockMovement::with('product')->latest()->get();

        return view('stock_movements.index', compact('stockMovements'));
    }

    public function create()
    {
        $products = Product::all();

        return view('stock_movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['type'] === 'masuk') {
                $product->increment('stock', $validated['quantity']);
            } else {
                if ($product->stock < $validated['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok barang tidak mencukupi.',
                    ]);
                }

                $product->decrement('stock', $validated['quantity']);
            }

            StockMovement::create($validated);
        });

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Data stok berhasil disimpan.');
    }
}
