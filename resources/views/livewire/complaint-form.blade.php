<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStockProducts = Product::where('stock', '<=', 10)->get();
        $lowStockCount = $lowStockProducts->count();
        $totalStockValue = Product::sum(DB::raw('stock * price'));

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'lowStockCount',
            'totalStockValue',
            'lowStockProducts'
        ));
    }
}
