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
        <h1>Order Management</h1>
        <a href="/orders/create" class="btn-save" style="text-decoration:none;">+ Create New Order</a>

        <table class="product-table" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Rice Name</th>
                    <th>Quantity (kg)</th>
                    <th>Price/kg</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($all_orders as $order)
                <tr>
                    <td>{{ $order->rice->rice_name }}</td>
                    <td>{{ $order->quantity_kg }} kg</td>
                    <td>₱{{ number_format($order->price_at_purchase, 2) }}</td>
                    <td><strong>₱{{ number_format($order->total_amount, 2) }}</strong></td>
                    <td>{{ $order->status }}</td>                  
                    <td>
                    @if($order->status == 'Unpaid')
                        <form action="/payments/process/{{ $order->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-save" style="background-color: #27ae60;">Pay Now</button>
                        </form>
                    @else
                        <span style="color: #27ae60; font-weight: bold;">✔ Paid</span>
                    @endif
                </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>