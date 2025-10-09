<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function show($id)
    {
        $sale = Sale::with(['branch', 'saleItems.product'])->findOrFail($id);

        return view('receipts.show', compact('sale'));
    }

    public function download($id)
    {
        $sale = Sale::with(['branch', 'saleItems.product'])->findOrFail($id);

        $pdf = Pdf::loadView('receipts.thermal', compact('sale'))
            ->setPaper([0, 0, 226.77, 1000], 'portrait');

        $filename = "receipt_{$sale->id}.pdf";

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma'              => 'public',
            'Cache-Control'       => 'max-age=0, must-revalidate',
            'Content-Transfer-Encoding' => 'binary',
        ]);
    }

}
