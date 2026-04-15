


    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">

    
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

            <hr class="separator">

            <div class="back-link">
            <a href="/orders">Back to Menu</a>
        </div>
        </form>
    </div>
</div>
