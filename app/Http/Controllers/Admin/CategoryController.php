<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index() { return view('admin.categories.index', ['categories' => ProductCategory::withCount('products')->orderBy('order')->get()]); }
    public function create() { return view('admin.categories.create'); }

    public function store(Request $request)
    {
        $v = $request->validate(['name' => 'required|max:255', 'description' => 'nullable', 'image' => 'nullable|image|max:2048', 'meta_title' => 'nullable|max:255', 'meta_description' => 'nullable']);
        $v['slug'] = Str::slug($v['name']);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('categories', 'public');
        ProductCategory::create($v);
        return redirect()->route('admin.categories.index')->with('success', 'Category created!');
    }

    public function edit(ProductCategory $category) { return view('admin.categories.edit', compact('category')); }

    public function update(Request $request, ProductCategory $category)
    {
        $v = $request->validate(['name' => 'required|max:255', 'description' => 'nullable', 'image' => 'nullable|image|max:2048', 'meta_title' => 'nullable|max:255', 'meta_description' => 'nullable']);
        $v['slug'] = Str::slug($v['name']);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('categories', 'public');
        $category->update($v);
        return redirect()->route('admin.categories.index')->with('success', 'Updated!');
    }

    public function destroy(ProductCategory $category) { $category->delete(); return redirect()->route('admin.categories.index')->with('success', 'Deleted!'); }
}
