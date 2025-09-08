<!DOCTYPE html>
<html>
<head>
    <title>Profit & Loss Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
        h3 { margin-bottom: 5px; }
    </style>
</head>
<body>
    <h2>Profit & Loss Report</h2>
    <p><strong>From:</strong> {{ $start->format('d M Y') }} <strong>To:</strong> {{ $end->format('d M Y') }}</p>

    <h3>Stock In</h3>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Total Stock In</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockIn as $in)
            <tr>
                <td>{{ $in->product_name }}</td>
                <td>{{ $in->total_in }}</td>
                <td>{{ number_format($in->total_cost, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Stock Out & Profit</h3>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Total Sold</th>
                <th>Total Discount</th>
                <th>Profit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOut as $out)
            <tr>
                <td>{{ $out->product_name }}</td>
                <td>{{ $out->total_out }}</td>
                <td>{{ number_format($out->total_discount, 2) }}</td>
                <td>{{ number_format($out->profit, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Summary</h3>
    <p><strong>Total Discount:</strong> {{ number_format($totalDiscount, 2) }} TSH</p>
    <p><strong>Total Profit:</strong> {{ number_format($totalProfit, 2) }} TSH</p>
    <p><strong>Total Expenses:</strong> {{ number_format($totalExpenses, 2) }} TSH</p>
    <p><strong>Net {{ $status }}:</strong> <span style="color: {{ $status === 'Profit' ? 'green' : 'red' }}">{{ number_format($netProfit, 2) }} TSH</span></p>
</body>
</html>
