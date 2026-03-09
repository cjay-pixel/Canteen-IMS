<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Details</title>
</head>
<body>
    <h1>Supplier Details</h1>

    <a href="{{ route('suppliers.index') }}">Back to Suppliers</a>

    <hr>

    <p><strong>Supplier Code:</strong> {{ $supplier->supplier_code }}</p>
    <p><strong>Supplier Name:</strong> {{ $supplier->supplier_name }}</p>
    <p><strong>Email:</strong> {{ $supplier->contact_email }}</p>
    <p><strong>Contact Number:</strong> {{ $supplier->contact_number }}</p>

    <h2>Products Supplied</h2>
    @if($supplier->products->count())
        <ul>
            @foreach($supplier->products as $product)
                <li>
                    {{ $product->product_name }} |
                    Quantity: {{ $product->pivot->quantity }} |
                    Delivery Ref: {{ $product->pivot->delivery_reference }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No products supplied yet.</p>
    @endif
</body>
</html>