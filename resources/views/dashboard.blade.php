@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Canteen Inventory Dashboard</h1>
        <p class="text-muted mb-0">Manage products, suppliers, and stock deliveries in one place.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <p>Total Products</p>
                <h2>{{ \App\Models\Product::count() }}</h2>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Manage Products</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-4">
                <p>Total Suppliers</p>
                <h2>{{ \App\Models\Supplier::count() }}</h2>
                <a href="{{ route('suppliers.index') }}" class="btn btn-primary mt-3">Manage Suppliers</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-4">
                <p>Total Stock Entries</p>
                <h2>{{ \App\Models\StockEntry::count() }}</h2>
                <a href="{{ route('stock_entries.create') }}" class="btn btn-primary mt-3">Add Stock Entry</a>
            </div>
        </div>
    </div>

    <div class="card p-4 mt-4">
        <h4 class="mb-3">Quick Actions</h4>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.create') }}" class="btn btn-outline-primary">Create Product</a>
            <a href="{{ route('suppliers.create') }}" class="btn btn-outline-success">Create Supplier</a>
            <a href="{{ route('stock_entries.create') }}" class="btn btn-outline-dark">Add Stock Entry</a>
        </div>
    </div>
@endsection