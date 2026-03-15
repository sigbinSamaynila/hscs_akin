<?php

namespace App\Http\Controllers\Maintenance;
use App\Http\Controllers\ActivityLogController; 
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserController;


class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return view('maintenance.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('maintenance.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $category = Category::create($request->only('name'));
         ActivityLogController::log(
            Auth::user()->name ?? $category->name, 
            'CREATE_CATEGORY',
            "Created category: {$category->name}" 
        );

        return redirect()->route('maintenance.categories.index')
                         ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('maintenance.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ]);
 $oldName = $category->name;
        $category->update($request->only('name'));

 ActivityLogController::log(
            Auth::user()->name ?? 'Admin', 
            'UPDATE_CATEGORY', 
            "Updated category from '{$oldName}' to '{$category->name}'"
        );

        return redirect()->route('maintenance.categories.index')
                         ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
         $categoryName = $category->name;
        $category->delete();
         ActivityLogController::log(
            Auth::user()->name ?? 'System', 
            'DELETE_CATEGORY',
            "Deleted category: {$categoryName}" 
        );
        return redirect()->route('maintenance.categories.index')
                         ->with('success', 'Category deleted successfully.');
    }
}
