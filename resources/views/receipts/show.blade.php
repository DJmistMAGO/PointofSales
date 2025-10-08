<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $sale->id }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #fff;
            color: #000;
            margin: 0;
            padding: 20px;
        }

        .receipt {
            max-width: 360px;
            margin: auto;
            border: 1px dashed #000;
            padding: 16px;
        }

        h2, h4, p {
            margin: 0;
            text-align: center;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
        }

        tfoot td {
            border-top: 1px dashed #000;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .print-btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 8px;
            background: #1A5319;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            .print-btn { display: none; }
            body { padding: 0; margin: 0; }
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>{{ $sale->branch->name ?? 'Branch' }}</h2>
    <p>{{ now()->format('M d, Y h:i A') }}</p>
    <h4>Receipt #{{ $sale->id }}</h4>
    <p>Payment: <strong>{{ $sale->payment_method }}</strong></p>
    <hr>

    <table>
        <tbody>
        @foreach($sale->saleItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="right">{{ $item->quantity }} × {{ number_format($item->price, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td>Total</td>
            <td class="right">{{ number_format($sale->total_amount, 2) }}</td>
        </tr>
        </tfoot>
    </table>

    <hr>
    <p class="center">Thank you for shopping!</p>

    <button class="print-btn" onclick="window.print()">🖨️ Print Receipt</button>
</div>

</body>
</html>
