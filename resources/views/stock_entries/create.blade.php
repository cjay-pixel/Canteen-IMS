<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Stock Entry</title>
</head>
<body>
    <h1>Add Stock Entry</h1>

    <a href="{{ route('products.index') }}">View Products</a> |
    <a href="{{ route('suppliers.index') }}">View Suppliers</a>

    <hr>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('stock_entries.store') }}" method="POST">
        @csrf

        <div>
            <label for="product_id">Product:</label>
            <select name="product_id" id="product_id">
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="supplier_id">Supplier:</label>
            <select name="supplier_id" id="supplier_id">
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" min="1">
        </div>

        <br>

        <div>
            <label for="delivery_reference">Delivery Reference:</label>
            <input type="text" name="delivery_reference" id="delivery_reference">
        </div>

        <br>

        <button type="submit">Save Stock Entry</button>
    </form>
</body>
</html>