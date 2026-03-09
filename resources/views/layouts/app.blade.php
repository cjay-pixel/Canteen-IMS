<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Canteen Inventory System' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fb;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        .table thead th {
            background: #0d6efd;
            color: white;
            border: none;
        }
        .badge-soft {
            background: #e9f2ff;
            color: #0d6efd;
            font-weight: 600;
        }
        .page-title {
            font-weight: 700;
        }
        .stat-card h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }
        .stat-card p {
            margin: 0;
            color: #6c757d;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Canteen Inventory</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link text-white" href="{{ route('suppliers.index') }}">Suppliers</a>
                <a class="nav-link text-white" href="{{ route('stock_entries.create') }}">Stock Entry</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>