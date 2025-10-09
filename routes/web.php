<?php

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Branch;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReceiptController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/receipt/{id}', [ReceiptController::class, 'show'])->name('receipt.show');
Route::get('/receipt/{id}/download', [ReceiptController::class, 'download'])->name('receipt.download');
Route::get('/reports/daily', [App\Http\Controllers\ReportController::class, 'daily'])->name('reports.daily');


// routes/web.php


Route::get('/api/dashboard-stats', function () {
    return response()->json([
        'today_sales'    => DB::table('sales')->whereDate('created_at', now())->sum('total_amount'),
        'total_products' => DB::table('products')->count(),
        'branches'       => DB::table('branches')->count(),
        'reports'        => DB::table('sales')->count(),
    ]);
});

Route::get('/api/pos-stats', function () {
    return response()->json([
        'today_sales'    => DB::table('sales')->whereDate('created_at', now())->sum('total_amount'),
        'items_sold'     => DB::table('sale_items')->whereDate('created_at', now())->sum('quantity'),
        'branches_active'=> Branch::count(),
    ]);
});

// Recent sales (last 5)
Route::get('/api/recent-sales', function () {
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

Route::get('/api/weekly-sales', function () {
    $sales = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->format('Y-m-d');
        $total = DB::table('sales')->whereDate('created_at', $date)->sum('total_amount');
        $sales[] = [
            'date' => Carbon::parse($date)->format('M d'),
            'total' => $total,
        ];
    }
    return response()->json($sales);
});

Route::get('/api/daily-sales', function () {
    $sales = [];
    for ($hour = 0; $hour < 24; $hour++) {
        $start = now()->startOfDay()->addHours($hour);
        $end   = $start->copy()->endOfHour();

        $total = DB::table('sales')
            ->whereBetween('created_at', [$start, $end])
            ->sum('total_amount');

        $sales[] = [
            'hour'  => $start->format('H:00'),
            'total' => $total,
        ];
    }
    return response()->json($sales);
});

Route::get('/api/stock-per-branch', function () {
    $branches = DB::table('branches')->get();
    $products = DB::table('products')->get();

    $data = $branches->map(function ($branch) use ($products) {
        $productStocks = $products->map(function ($product) use ($branch) {
            $stock = DB::table('product_stocks')
                ->where('branch_id', $branch->id)
                ->where('product_id', $product->id)
                ->sum('quantity');

            return [
                'product' => $product->name,
                'stock'   => $stock,
            ];
        });

        return [
            'branch'  => $branch->name,
            'products'=> $productStocks,
        ];
    });

    return response()->json($data);
});

Route::view('/{any}', 'welcome')->where('any', '.*');
