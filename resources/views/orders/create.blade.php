<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div class="product-card">
        <h1>Create New Order</h1>

        <form action="/orders/store" method="POST" class="product-form">
            @csrf
            <div class="form-group">
                <label>Select Rice Item:</label>
                <select name="rice_id" required style="width: 100%; padding: 10px;">
                    @foreach($rice_options as $rice)
                        <option value="{{ $rice->id }}">{{ $rice->rice_name }} (₱{{ $rice->price_per_kg }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Input Quantity (kg):</label>
                <input type="number" name="quantity_kg" min="1" required>
            </div>

            <button type="submit" class="btn-save">Save Order</button>
        </form>
    </div>
</div>
</body>
</html>