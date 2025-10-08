<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily()
    {
        $sales = Sale::whereDate('created_at', today())->get();
        return view('reports.daily', compact('sales'));
    }

}
