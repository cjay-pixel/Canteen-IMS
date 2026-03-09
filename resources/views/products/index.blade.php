<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <h1>Product List</h1>

    <a href="{{ route('products.create') }}">Create Product</a> |
    <a href="{{ route('stock_entries.create') }}">Add Stock Entry</a> |
    <a href="{{ route('suppliers.index') }}">View Suppliers</a>

    <hr>

    @if($products->count())
        <ul>
            @foreach($products as $product)
                <li>
                    <a href="{{ route('products.show', $product->id) }}">
                        {{ $product->product_name }}
                    </a>
                    - Code: {{ $product->product_code }}
                    - Price: {{ $product->price }}
                    - Current Stock: {{ $product->current_stock }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No products found.</p>
    @endif
</body>
</html>