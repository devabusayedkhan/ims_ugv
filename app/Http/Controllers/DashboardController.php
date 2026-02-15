<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $lowStockCount = Product::whereColumn('current_stock', '<=', 'reorder_level')->count();

        $todayMovements = StockMovement::with('product')
            ->whereDate('moved_at', now()->toDateString())
            ->latest('moved_at')
            ->limit(10)
            ->get();

        $todaySalesTotal = Sale::whereDate('sold_at', now()->toDateString())->sum('total');

        return view('dashboard', compact('totalProducts', 'lowStockCount', 'todayMovements', 'todaySalesTotal'));
    }
}
