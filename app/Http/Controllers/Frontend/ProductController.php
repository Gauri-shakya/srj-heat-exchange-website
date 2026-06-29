<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ReplacementBrand;
use App\Models\ReplacementPart;

class ProductController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::active()->withCount('products')->get();
        $products = Product::active()->with('category')->paginate(12);
        return view('frontend.products.index', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();
        return view('frontend.products.show', compact('product', 'relatedProducts'));
    }

    public function category(ProductCategory $category)
    {
        $products = $category->products()->active()->paginate(12);
        return view('frontend.products.category', compact('category', 'products'));
    }

    public function replacementParts()
    {
        $brands = ReplacementBrand::active()->withCount('parts')->get();
        return view('frontend.products.replacement-parts', compact('brands'));
    }

    public function replacementBrand(ReplacementBrand $brand)
    {
        $parts = $brand->parts()->active()->paginate(12);
        return view('frontend.products.replacement-brand', compact('brand', 'parts'));
    }
}
