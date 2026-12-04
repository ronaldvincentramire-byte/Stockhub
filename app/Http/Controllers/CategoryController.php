<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $http)
    {
        $search = $http->get('search');
        $categories = Category::with(['user', 'products'])
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()->paginate(20)->withQueryString();
        return view('categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $http)
    {
        $validated = $http->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);
        $validated['user_id'] = auth()->id() ?? 1;
        Category::create($validated);
        return redirect()->route('categories.index')->with('success', 'Category created!');
    }

    public function show($id)
    {
        $category = Category::with(['user', 'products'])->findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $http, $id)
    {
        $category = Category::findOrFail($id);
        $validated = $http->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$id,
            'description' => 'nullable|string',
        ]);
        $category->update($validated);
        return redirect()->route('categories.index')->with('success', 'Category updated!');
    }

    public function destroy($id)
    {
        $category = Category::withCount('products')->findOrFail($id);
        // BAWAL I-DELETE PAG MAY PRODUCTS PA - ITO YUNG SAFE DELETE SA RUBRIC
        if ($category->products_count > 0) {
            return back()->with('success', 'Cannot delete! This category still has ' . $category->products_count . ' product(s). Move them first.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted!');
    }
}