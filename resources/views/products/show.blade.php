<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
</head>
<body>
    <h1>Product Details</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    <hr>

    <p><strong>Product Code:</strong> {{ $product->product_code }}</p>
    <p><strong>Product Name:</strong> {{ $product->product_name }}</p>
    <p><strong>Price:</strong> {{ $product->price }}</p>
    <p><strong>Current Stock:</strong> {{ $product->current_stock }}</p>

    <h2>Suppliers Who Delivered This Product</h2>
    @if($product->suppliers->count())
        <ul>
            @foreach($product->suppliers as $supplier)
                <li>
                    {{ $supplier->supplier_name }} |
                    Quantity: {{ $supplier->pivot->quantity }} |
                    Delivery Ref: {{ $supplier->pivot->delivery_reference }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No suppliers found for this product.</p>
    @endif

    <h2>Stock Entry History</h2>
    @if($product->stockEntries->count())
        <ul>
            @foreach($product->stockEntries as $entry)
                <li>
                    Supplier: {{ $entry->supplier->supplier_name }} |
                    Quantity: {{ $entry->quantity }} |
                    Delivery Ref: {{ $entry->delivery_reference }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No stock history found.</p>
    @endif
</body>
</html>