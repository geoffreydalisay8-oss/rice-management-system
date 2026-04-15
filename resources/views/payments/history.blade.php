 
 <x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('PAYMENT HISTORY') }}
        </h2>
    </x-slot>
 <div class="container">
    <div class="product-card">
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
        
    </div>
</div>
</x-app-layout>