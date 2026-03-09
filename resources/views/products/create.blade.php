@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="page-title mb-1">Create Product</h1>
        <p class="text-muted mb-0">Add a new product to the canteen inventory.</p>
    </div>

    <div class="card p-4">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Product Code</label>
                <input type="text" name="product_code" class="form-control" value="{{ old('product_code') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection