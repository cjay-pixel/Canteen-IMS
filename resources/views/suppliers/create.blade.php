<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Supplier</title>
</head>
<body>
    <h1>Create Supplier</h1>

    <a href="{{ route('suppliers.index') }}">Back to Suppliers</a>

    <hr>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div>
            <label>Supplier Code:</label>
            <input type="text" name="supplier_code">
        </div>

        <br>

        <div>
            <label>Supplier Name:</label>
            <input type="text" name="supplier_name">
        </div>

        <br>

        <div>
            <label>Contact Email:</label>
            <input type="email" name="contact_email">
        </div>

        <br>

        <div>
            <label>Contact Number:</label>
            <input type="text" name="contact_number">
        </div>

        <br>

        <button type="submit">Save Supplier</button>
    </form>
</body>
</html>