<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="container">
    <div class="product-card">
        <h1>Create New Order</h1>

        <form action="/orders/store" method="POST" class="product-form">
            @csrf
            
            <div class="form-group">
                <label>Select Rice Variety:</label>
                <select name="rice_id" class="form-control" required>
                    <option value="">-- Choose Rice --</option>
                    @foreach($rice_options as $r)
                        <option value="{{ $r->id }}">
                            {{ $r->rice_name }} (₱{{ $r->price_per_kg }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Quantity (in Kilograms):</label>
                <input type="number" name="quantity_kg" min="1" required placeholder="0">
            </div>

            <button type="submit" class="btn-save">Calculate & Save Order</button>
        </form>

        <div class="back-link">
            <a href="/orders">Cancel</a>
        </div>
    </div>
</div>
</body>
</html>