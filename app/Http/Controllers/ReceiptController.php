<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show($id)
    {
        $sale = Sale::with(['branch', 'saleItems.product'])->findOrFail($id);

        return view('receipts.show', compact('sale'));
    }
}
