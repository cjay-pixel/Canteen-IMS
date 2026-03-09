<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers</title>
</head>
<body>
    <h1>Supplier List</h1>

    <a href="{{ route('suppliers.create') }}">Create Supplier</a> |
    <a href="{{ route('products.index') }}">View Products</a> |
    <a href="{{ route('stock_entries.create') }}">Add Stock Entry</a>

    <hr>

    @if($suppliers->count())
        <ul>
            @foreach($suppliers as $supplier)
                <li>
                    <a href="{{ route('suppliers.show', $supplier->id) }}">
                        {{ $supplier->supplier_name }}
                    </a>
                    - Code: {{ $supplier->supplier_code }}
                    - Email: {{ $supplier->contact_email }}
                    - Contact: {{ $supplier->contact_number }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No suppliers found.</p>
    @endif
</body>
</html>