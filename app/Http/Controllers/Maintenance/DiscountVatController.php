<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Vat;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ActivityLogController; // Import the ActivityLogController for logging activities

class DiscountVatController extends Controller
{
    public function index()
    {
        $vat = Vat::first();
        $discounts = Discount::paginate(10);
        return view('maintenance.discount_vat.index', compact('vat', 'discounts'));
    }

    public function updateVat(Request $request)
    {
        $request->validate([
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        $vat = Vat::first();
        $vat->update(['rate' => $request->rate]);

        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'UPDATE_VAT',
            "Updated VAT rate to {$request->rate}"
        );

        return redirect()->route('maintenance.discount.vat.index')
                         ->with('success', 'VAT updated successfully.');
    }

    public function storeDiscount(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        Discount::create($request->all());

        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'CREATE_DISCOUNT',
            "Created discount: {$request->name}"
        );

        return redirect()->route('maintenance.discount.vat.index')
                         ->with('success', 'Discount created successfully.');
    }

    public function updateDiscount(Request $request, Discount $discount)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        $discount->update($request->all());

        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'UPDATE_DISCOUNT',
            "Updated discount: {$discount->name}"
        );

        return redirect()->route('maintenance.discount.vat.index')
                         ->with('success', 'Discount updated successfully.');
    }

    public function destroyDiscount(Discount $discount)
    {
        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'DELETE_DISCOUNT',
            "Deleted discount: {$discount->name}"
        );

        $discount->delete();
        return redirect()->route('maintenance.discount.vat.index')
                         ->with('success', 'Discount deleted successfully.');
    }
}