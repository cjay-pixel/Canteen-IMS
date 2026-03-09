<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Canteen Inventory Dashboard</title>
</head>
<body>

    <h1>Canteen Inventory Management System</h1>

    <hr>

    <h2>Modules</h2>

    <ul>
        <li>
            <a href="{{ route('products.index') }}">
                Manage Products
            </a>
        </li>

        <li>
            <a href="{{ route('suppliers.index') }}">
                Manage Suppliers
            </a>
        </li>

        <li>
            <a href="{{ route('stock_entries.create') }}">
                Add Stock Entry
            </a>
        </li>
    </ul>

    <hr>

    <p>
        Use the modules above to manage products, suppliers, and stock deliveries.
    </p>

</body>
</html>