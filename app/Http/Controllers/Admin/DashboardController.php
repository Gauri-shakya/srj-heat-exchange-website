<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Testimonial;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'blogs' => Blog::count(),
            'enquiries' => Contact::count(),
            'unreadEnquiries' => Contact::unread()->count(),
            'testimonials' => Testimonial::count(),
            'clients' => Client::count(),
        ];
        $recentEnquiries = Contact::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentEnquiries'));
    }

    public function login()
    {
        if (auth()->check() && auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (!auth()->user()->is_admin) {
                Auth::logout();
                return back()->withErrors(['email' => 'You do not have admin access.']);
            }
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
