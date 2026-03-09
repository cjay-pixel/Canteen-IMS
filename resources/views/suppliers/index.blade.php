@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title mb-1">Suppliers</h1>
            <p class="text-muted mb-0">View and manage all suppliers.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.create') }}" class="btn btn-success">Create Supplier</a>
            <a href="{{ route('stock_entries.create') }}" class="btn btn-dark">Add Stock Entry</a>
        </div>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Supplier Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td><span class="badge badge-soft">{{ $supplier->supplier_code }}</span></td>
                            <td>{{ $supplier->supplier_name }}</td>
                            <td>{{ $supplier->contact_email }}</td>
                            <td>{{ $supplier->contact_number }}</td>
                            <td>
                                <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-sm btn-outline-success">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection