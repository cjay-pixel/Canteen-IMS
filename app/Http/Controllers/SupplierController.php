<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function show($id)
    {
        $supplier = Supplier::with(['products', 'stockEntries.product'])->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_code' => 'required|unique:suppliers,supplier_code',
            'supplier_name' => 'required',
            'contact_email' => 'required|email|unique:suppliers,contact_email',
            'contact_number' => 'required',
        ]);

        Supplier::create([
            'supplier_code' => $request->supplier_code,
            'supplier_name' => $request->supplier_name,
            'contact_email' => $request->contact_email,
            'contact_number' => $request->contact_number,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }
}