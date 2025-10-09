<?php

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Branch;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard-stats', function () {
    $todaySales = Sale::whereDate('created_at', today())->sum('total_amount');
    $totalProducts = Product::count();
    $branches = Branch::count();
    $reports = 8; // dummy for now

    return response()->json([
        'today_sales' => $todaySales,
        'total_products' => $totalProducts,
        'branches' => $branches,
        'reports' => $reports,
    ]);
});

Route::get('/pos-stats', function () {
    $todaySales = Sale::whereDate('created_at', today())->sum('total_amount');
    $itemsSold = DB::table('sale_items')->whereDate('created_at', today())->sum('quantity');
    $branchesActive = Branch::count();

    return response()->json([
        'today_sales' => $todaySales,
        'items_sold' => $itemsSold,
        'branches_active' => $branchesActive,
    ]);
});

// Recent sales (last 5)
Route::get('/recent-sales', function () {
    return DB::table('sale_items')
        ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
        ->join('products', 'sale_items.product_id', '=', 'products.id')
        ->orderBy('sales.created_at', 'desc')
        ->limit(5)
        ->select(
            'products.name as item',
            'sale_items.quantity as qty',
            DB::raw('(sale_items.quantity * sale_items.price) as total')
        )
        ->get();
});

Route::get('/weekly-sales', function () {
    $sales = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->format('Y-m-d');
        $total = DB::table('sales')->whereDate('created_at', $date)->sum('total_amount');
        $sales[] = ['date' => $date, 'total' => $total];
    }
    return response()->json($sales);
});
