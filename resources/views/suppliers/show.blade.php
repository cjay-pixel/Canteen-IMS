@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title mb-1">Supplier Details</h1>
            <p class="text-muted mb-0">Detailed view of the selected supplier.</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Back to Suppliers</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-4">
                <h4 class="mb-3">{{ $supplier->supplier_name }}</h4>
                <p><strong>Supplier Code:</strong> {{ $supplier->supplier_code }}</p>
                <p><strong>Email:</strong> {{ $supplier->contact_email }}</p>
                <p><strong>Contact Number:</strong> {{ $supplier->contact_number }}</p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4">
                <h4 class="mb-3">Products Supplied</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Delivery Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->products as $product)
                                <tr>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->pivot->quantity }}</td>
                                    <td>{{ $product->pivot->delivery_reference }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No products supplied yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection