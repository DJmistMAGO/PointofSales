<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $sale->id }}</title>
    <style>
        * {
            font-family: 'Courier New', monospace;
            font-size: 10pt;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            color: #000;
            margin: 0;
            padding: 4px;
        }

        .receipt {
            width: 100%;
            max-width: 80mm;
            margin: auto;
            text-align: center;
        }

        h2 {
            font-size: 12pt;
            margin-bottom: 4px;
        }

        .header p, .footer p {
            margin: 2px 0;
        }

        table {
            width: 100%;
            margin: 8px 0;
            border-collapse: collapse;
        }

        td {
            text-align: left;
            padding: 2px 0;
        }

        td.qty, td.price, td.sub {
            text-align: right;
        }

        tfoot td {
            border-top: 1px dashed #000;
            font-weight: bold;
            padding-top: 4px;
        }

        .footer {
            margin-top: 8px;
            border-top: 1px dashed #000;
            padding-top: 6px;
        }

        .print-btn {
            display: block;
            width: 100%;
            margin-top: 10px;
            padding: 6px;
            background: #1A5319;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 10pt;
        }

        @media print {
            .print-btn { display: none; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>{{ $sale->branch->name ?? 'Branch Name' }}</h2>
    <p>{{ now()->format('M d, Y h:i A') }}</p>
    <p>Receipt #: {{ $sale->id }}</p>
    <p>Payment: {{ $sale->payment_method }}</p>

    <hr style="border: none; border-top: 1px dashed #000;">

    <table>
        <tbody>
        @foreach($sale->saleItems as $item)
            <tr>
                <td colspan="2">{{ $item->product->name }}</td>
            </tr>
            <tr>
                <td class="qty">{{ $item->quantity }} x {{ number_format($item->price, 2) }}</td>
                <td class="sub">{{ number_format($item->subtotal, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td>Total:</td>
            <td class="sub">{{ number_format($sale->total_amount, 2) }}</td>
        </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Thank you for shopping!</p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨️ Print Receipt</button>
    <a href="{{ route('receipt.download', $sale->id) }}" class="print-btn" style="background:#508D4E; text-decoration:none; display:block;">📄 Download PDF</a>
</div>

</body>
</html>
