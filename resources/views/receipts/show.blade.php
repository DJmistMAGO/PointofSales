<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $sale->id }}</title>

    <!-- ✅ Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --receipt-width: {{ config('app.receipt_width') == 58 ? '58mm' : '80mm' }};
        }

        body {
            background: #f8fafc;
            display: flex;
            justify-content: center;
            margin: 0;
            padding: 10px;
            font-family: 'Courier New', monospace;
            font-size: 10pt;
        }

        .receipt {
            width: var(--receipt-width);
            background: #fff;
            border: 1px solid #dee2e6;
            padding: 1rem;
        }

        hr {
            border-top: 1px dashed #000;
            opacity: 1;
            margin: 0.5rem 0;
        }

        table {
            font-size: 10pt;
        }

        tfoot td {
            border-top: 1px dashed #000 !important;
            font-weight: bold;
            padding-top: 4px !important;
        }

        .footer {
            border-top: 1px dashed #000;
            margin-top: 0.75rem;
            padding-top: 0.5rem;
            font-size: 9pt;
        }

        /* Buttons styling */
        .btn-print {
            background-color: #1A5319;
            color: #fff;
        }

        .btn-pdf {
            background-color: #508D4E;
            color: #fff;
        }

        .btn-print:hover, .btn-pdf:hover {
            opacity: 0.9;
        }

        /* 🖨️ Thermal Print Fix */
        @media print {
            @page {
                size: var(--receipt-width) auto;
                margin: 0;
            }

            html, body {
                width: var(--receipt-width);
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .receipt {
                border: none;
                padding: 0;
                width: 100%;
                margin: 0;
                box-shadow: none;
            }

            .actions, button, a {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="receipt text-center">
    <div class="header mb-2">
        <h6 class="fw-bold mb-0">{{ $sale->branch->name ?? 'Branch Name' }}</h6>
        <p class="mb-0">{{ now()->format('M d, Y h:i A') }}</p>
        <small class="d-block">Receipt #: {{ $sale->id }}</small>
        <small>Payment: {{ $sale->payment_method }}</small>
    </div>

    <hr>

    <table class="table table-borderless mb-0">
        <tbody>
        @foreach($sale->saleItems as $item)
            <tr>
                <td colspan="2" class="text-start fw-semibold">{{ $item->product->name }}</td>
            </tr>
            <tr>
                <td class="text-start">{{ $item->quantity }} x {{ number_format($item->price, 2) }}</td>
                <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td class="text-start">Total:</td>
            <td class="text-end">{{ number_format($sale->total_amount, 2) }}</td>
        </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p class="mb-0">Thank you for shopping!</p>
    </div>

    <div class="actions mt-3 d-flex flex-column align-items-center gap-2">
        <button class="btn btn-print w-75" onclick="window.print()">🖨️ Print Receipt</button>
        <a href="{{ route('receipt.download', $sale->id) }}" class="btn btn-pdf w-75">📄 Download PDF</a>
    </div>
</div>

<!-- Optional Bootstrap JS for consistent UI behavior -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
