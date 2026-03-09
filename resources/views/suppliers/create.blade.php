@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="page-title mb-1">Create Supplier</h1>
        <p class="text-muted mb-0">Add a new supplier to the system.</p>
    </div>

    <div class="card p-4">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Supplier Code</label>
                <input type="text" name="supplier_code" class="form-control" value="{{ old('supplier_code') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier Name</label>
                <input type="text" name="supplier_name" class="form-control" value="{{ old('supplier_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Contact Email</label>
                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Save Supplier</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection