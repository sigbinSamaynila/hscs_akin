<?php

namespace App\Http\Controllers\Maintenance;


use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ActivityLogController; // Add this import

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('maintenance.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('maintenance.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'has_expiration' => 'required|boolean',
        ]);

        Product::create($request->all());
        $product = Product::all();

        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'CREATE_PRODUCT',
            "Created product: {$product->first()->name}"
        );

        return redirect()->route('maintenance.products.index')
                         ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        ActivityLogController::log(
            Auth::user()->name ?? 'Admin',
            'EDIT_PRODUCT',
            "Editing product: {$product->first()->name}"
        );
        return view('maintenance.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'has_expiration' => 'required|boolean',
        ]);

        $product->update($request->all());
        $product = Product::all();

        ActivityLogController::log(
            Auth::user()->name??'Admin',
            'UPDATE_PRODUCT',
            "Updated product:{$product->first()->name}"
        );


        return redirect()->route('maintenance.products.index')
                         ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

          
        $product = Product::all();
        ActivityLogController::log(
            Auth::user()->name??'Admin',
            'DELETE_PRODUCT',
            "Deleted product: {$product->first()->name}"
        );
        return redirect()->route('maintenance.products.index')
                         ->with('success', 'Product deleted successfully.');
    }
}