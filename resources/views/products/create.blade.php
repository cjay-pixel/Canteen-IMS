<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
</head>
<body>
    <h1>Create Product</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    <hr>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div>
            <label>Product Code:</label>
            <input type="text" name="product_code">
        </div>

        <br>

        <div>
            <label>Product Name:</label>
            <input type="text" name="product_name">
        </div>

        <br>

        <div>
            <label>Price:</label>
            <input type="number" step="0.01" name="price">
        </div>

        <br>

        <button type="submit">Save Product</button>
    </form>
</body>
</html>