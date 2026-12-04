<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Kung walang table pa, 0 lang para hindi mag-error
        $totalProducts = Schema::hasTable('products') ? Product::count() : 0;
        $totalCategories = Schema::hasTable('categories') ? Category::count() : 0;
        $totalStudents = Schema::hasTable('students') ? Student::count() : 0;

        $lowStockCount = 0;
        $lowStockProducts = collect();
        $totalValue = 0;
        if (Schema::hasTable('products')) {
            $lowStockCount = Product::where('quantity', '<=', 5)->count();
            $lowStockProducts = Product::where('quantity', '<=', 5)->orderBy('quantity')->take(5)->get();
            // TOTAL INVENTORY VALUE - Price x Quantity
            $totalValue = Product::sum(DB::raw('price * quantity'));
        }

        $recentMovements = collect();
        if (Schema::hasTable('stock_movements')) {
            $recentMovements = StockMovement::with('product')->latest()->take(5)->get();
        }

        $data = compact(
            'totalProducts',
            'totalCategories',
            'totalStudents',
            'lowStockCount',
            'lowStockProducts',
            'totalValue',
            'recentMovements'
        );

        
        if (view()->exists('dashboard.index')) {
            return view('dashboard.index', $data);
        }

        return view('dashboard', $data);
    }
}