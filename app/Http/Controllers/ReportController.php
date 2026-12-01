<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Location;
use App\Models\StockMovement;

class ReportController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'location'])
            ->orderBy('name')
            ->get();

        $totalBarang = Product::count();

        $totalStok = Product::sum('stock');

        $totalKategori = Category::count();

        $totalLokasi = Location::count();

        $stokMenipis = Product::where('stock', '<=', 5)->count();

        $totalBarangMasuk = StockMovement::where('type', 'masuk')
            ->sum('quantity');

        $totalBarangKeluar = StockMovement::where('type', 'keluar')
            ->sum('quantity');

        return view('reports.index', compact(
            'products',
            'totalBarang',
            'totalStok',
            'totalKategori',
            'totalLokasi',
            'stokMenipis',
            'totalBarangMasuk',
            'totalBarangKeluar'
        ));
    }
}
