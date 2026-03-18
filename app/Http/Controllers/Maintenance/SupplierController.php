<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ActivityLogController; // Add this import

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::paginate(10);
        return view('maintenance.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('maintenance.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:150',
            'address'    => 'required|string|max:255',
            'contact_no' => 'required|string|max:30',
            'email'      => 'required|email|max:150|unique:suppliers,email',
        ]);

        Supplier::create($request->all());
        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'CREATE_SUPPLIER',
            "Created supplier: {$request->name}"
        );

        return redirect()->route('maintenance.suppliers.index')
                         ->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'EDIT_SUPPLIER',
            "Editing supplier: {$supplier->name}"
        );
        return view('maintenance.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'       => 'required|string|max:150',
            'address'    => 'required|string|max:255',
            'contact_no' => 'required|string|max:30',
            'email'      => 'required|email|max:150|unique:suppliers,email,' . $supplier->id,
        ]);

        $supplier->update($request->all());
        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'UPDATE_SUPPLIER',
            "Updated supplier: {$supplier->name}"
        );
        return redirect()->route('maintenance.suppliers.index')
                         ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'DELETE_SUPPLIER',
            "Deleted supplier: {$supplier->name}"
        );
         return redirect()->route('maintenance.suppliers.index')
                          ->with('success', 'Supplier deleted successfully.');
        return redirect()->route('maintenance.suppliers.index')
                         ->with('success', 'Supplier deleted successfully.');
    }
}