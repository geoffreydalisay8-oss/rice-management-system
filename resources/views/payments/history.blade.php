<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div class="product-card">
        <h1>Payment History</h1>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Order ID</th>
                    <th>Rice Item</th>
                    <th>Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $p)
                <tr>
                    <td>{{ $p->created_at->format('M d, Y') }}</td>
                    <td>#{{ $p->order_id }}</td>
                    <td>{{ $p->order->rice->rice_name }}</td>
                    <td><strong>₱{{ number_format($p->amount_paid, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="back-link">
            <a href="/orders">Back to Orders</a>
        </div>
    </div>
</div>
</body>
</html>