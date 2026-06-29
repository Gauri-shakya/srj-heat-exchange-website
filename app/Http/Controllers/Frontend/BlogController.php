<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::active()->with('category')->paginate(9);
        $categories = BlogCategory::active()->withCount('blogs')->get();
        $featuredBlogs = Blog::active()->featured()->take(3)->get();
        return view('frontend.blog.index', compact('blogs', 'categories', 'featuredBlogs'));
    }

    public function show(Blog $blog)
    {
        $blog->increment('views');
        $blog->load('category', 'author');
        $relatedBlogs = Blog::active()
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->take(3)->get();
        return view('frontend.blog.show', compact('blog', 'relatedBlogs'));
    }

    public function category(BlogCategory $category)
    {
        $blogs = $category->blogs()->active()->paginate(9);
        return view('frontend.blog.category', compact('category', 'blogs'));
    }
}
