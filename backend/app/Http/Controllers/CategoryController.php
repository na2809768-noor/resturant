<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();

        return view('layouts.categories', compact('categories'));
    }

    public function customerCategories()
    {
        $categories = Category::where('status', true)
            ->withCount('products')
            ->latest()
            ->get();

        return view('customer.categories', compact('categories'));
    }

    public function apiIndex()
    {
        $categories = Category::where('status', true)
            ->withCount('products')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Category::create($validated);

        return redirect()->route('categories')
            ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('categories')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('categories')
            ->with('success', 'Category deleted successfully.');
    }
}