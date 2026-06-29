<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::active()->get();
        $categories = ProductCategory::active()->with('products')->get();
        $featuredProducts = Product::active()->featured()->take(6)->get();
        $services = Service::active()->take(4)->get();
        $blogs = Blog::active()->take(3)->get();
        $testimonials = Testimonial::active()->get();
        $clients = Client::active()->get();
        $faqs = Faq::active()->forPage('home')->get();

        return view('frontend.home', compact(
            'sliders', 'categories', 'featuredProducts', 'services',
            'blogs', 'testimonials', 'clients', 'faqs'
        ));
    }

    public function about()
    {
        $team = \App\Models\TeamMember::active()->get();
        return view('frontend.about', compact('team'));
    }
}
