@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title mb-1">Product Details</h1>
            <p class="text-muted mb-0">Detailed view of the selected product.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Back to Products</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-4">
                <h4 class="mb-3">{{ $product->product_name }}</h4>
                <p><strong>Product Code:</strong> {{ $product->product_code }}</p>
                <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
                <p><strong>Current Stock:</strong> 
                    <span class="badge bg-success">{{ $product->current_stock }}</span>
                </p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h4 class="mb-3">Suppliers Who Delivered This Product</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Quantity</th>
                                <th>Delivery Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->suppliers as $supplier)
                                <tr>
                                    <td>{{ $supplier->supplier_name }}</td>
                                    <td>{{ $supplier->pivot->quantity }}</td>
                                    <td>{{ $supplier->pivot->delivery_reference }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No suppliers found for this product.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card p-4">
                <h4 class="mb-3">Stock Entry History</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Quantity</th>
                                <th>Delivery Reference</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockEntries as $entry)
                                <tr>
                                    <td>{{ $entry->supplier->supplier_name }}</td>
                                    <td>{{ $entry->quantity }}</td>
                                    <td>{{ $entry->delivery_reference }}</td>
                                    <td>{{ $entry->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No stock history found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection