@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="page-title mb-1">Add Stock Entry</h1>
        <p class="text-muted mb-0">Record a new delivery and update product stock automatically.</p>
    </div>

    <div class="card p-4">
        <form action="{{ route('stock_entries.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->product_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select">
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->supplier_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" min="1" class="form-control" value="{{ old('quantity') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery Reference</label>
                <input type="text" name="delivery_reference" class="form-control" value="{{ old('delivery_reference') }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Save Stock Entry</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection