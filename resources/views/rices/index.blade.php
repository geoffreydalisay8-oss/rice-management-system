<x-app-layout>



<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rice Management System') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <div class="container">
    

    <form action="/rices/store" method="POST" class="product-form">
        @csrf
        
        <div class="form-group">
            <label for="rice_name">Rice Name:</label>
            <input type="text" id="rice_name" name="rice_name" required>
        </div>

        <div class="form-group">
            <label for="price_per_kg">Price per KG:</label>
            <input type="number" step="0.01" id="price_per_kg" name="price_per_kg" required>
        </div>

        <div class="form-group">
            <label for="stock_quantity">Initial Stock (kg):</label>
            <input type="number" id="stock_quantity" name="stock_quantity" required>
        </div>
            <div class="form-group">
            <label>Description:</label>
            <textarea name="description"></textarea>
        </div>

        <button type="submit" class="btn-submit">Add Rice Product</button>
    </form>

    <hr>

    <table class="product-table" border="1">
        <thead>
            <tr>
                <th>ID</th> 
                <th>Rice Name</th>
                <th>Description</th>
                <th>Price/kg</th>
                <th>Current Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rice_list as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->rice_name }}</td>
                <td>{{ $item->description }}</td>
                <td>₱{{ $item->price_per_kg }}</td>
                <td>{{ $item->stock_quantity }} kg</td>
                <td>
                    <a href="/rices/edit/{{ $item->id }}">Edit</a>

                    <form action="/rices/delete/{{ $item->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</x-app-layout>
