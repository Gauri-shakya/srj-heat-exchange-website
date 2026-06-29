<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Client;
use App\Models\TeamMember;
use App\Models\BlogCategory;
use App\Models\ReplacementBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GeneralCrudController extends Controller
{
    // Services
    public function services() { return view('admin.services.index', ['services' => Service::orderBy('order')->get()]); }
    public function createService() { return view('admin.services.create'); }
    public function storeService(Request $request)
    {
        $v = $request->validate(['title' => 'required|max:255', 'short_description' => 'nullable', 'description' => 'nullable', 'icon' => 'nullable|max:100', 'image' => 'nullable|image|max:2048']);
        $v['slug'] = Str::slug($v['title']); $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('services', 'public');
        Service::create($v);
        return redirect()->route('admin.services.index')->with('success', 'Service added!');
    }
    public function editService(Service $service) { return view('admin.services.edit', compact('service')); }
    public function updateService(Request $request, Service $service)
    {
        $v = $request->validate(['title' => 'required|max:255', 'short_description' => 'nullable', 'description' => 'nullable', 'icon' => 'nullable|max:100', 'image' => 'nullable|image|max:2048']);
        $v['slug'] = Str::slug($v['title']); $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('services', 'public');
        $service->update($v);
        return redirect()->route('admin.services.index')->with('success', 'Updated!');
    }
    public function destroyService(Service $service) { $service->delete(); return redirect()->route('admin.services.index')->with('success', 'Deleted!'); }

    // FAQs
    public function faqs() { return view('admin.faqs.index', ['faqs' => Faq::orderBy('order')->get()]); }
    public function createFaq() { return view('admin.faqs.create'); }
    public function storeFaq(Request $request)
    {
        $v = $request->validate(['question' => 'required', 'answer' => 'required', 'page' => 'required|max:50']);
        $v['is_active'] = $request->has('is_active');
        Faq::create($v);
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added!');
    }
    public function editFaq(Faq $faq) { return view('admin.faqs.edit', compact('faq')); }
    public function updateFaq(Request $request, Faq $faq)
    {
        $v = $request->validate(['question' => 'required', 'answer' => 'required', 'page' => 'required|max:50']);
        $v['is_active'] = $request->has('is_active');
        $faq->update($v);
        return redirect()->route('admin.faqs.index')->with('success', 'Updated!');
    }
    public function destroyFaq(Faq $faq) { $faq->delete(); return redirect()->route('admin.faqs.index')->with('success', 'Deleted!'); }

    // Clients
    public function clients() { return view('admin.clients.index', ['clients' => Client::orderBy('order')->get()]); }
    public function createClient() { return view('admin.clients.create'); }
    public function storeClient(Request $request)
    {
        $v = $request->validate(['name' => 'required|max:255', 'logo' => 'required|image|max:1024', 'website' => 'nullable|url|max:255']);
        $v['is_active'] = $request->has('is_active');
        $v['logo'] = $request->file('logo')->store('clients', 'public');
        Client::create($v);
        return redirect()->route('admin.clients.index')->with('success', 'Client added!');
    }
    public function destroyClient(Client $client) { $client->delete(); return redirect()->route('admin.clients.index')->with('success', 'Deleted!'); }

    // Team
    public function team() { return view('admin.team.index', ['members' => TeamMember::orderBy('order')->get()]); }
    public function createTeam() { return view('admin.team.create'); }
    public function storeTeam(Request $request)
    {
        $v = $request->validate(['name' => 'required|max:255', 'designation' => 'required|max:255', 'bio' => 'nullable', 'photo' => 'nullable|image|max:1024', 'email' => 'nullable|email', 'phone' => 'nullable|max:20', 'linkedin' => 'nullable|max:255']);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('photo')) $v['photo'] = $request->file('photo')->store('team', 'public');
        TeamMember::create($v);
        return redirect()->route('admin.team.index')->with('success', 'Member added!');
    }
    public function destroyTeam(TeamMember $member) { $member->delete(); return redirect()->route('admin.team.index')->with('success', 'Deleted!'); }

    // Blog Categories
    public function blogCategories() { return view('admin.blog-categories.index', ['categories' => BlogCategory::withCount('blogs')->get()]); }
    public function storeBlogCategory(Request $request)
    {
        $v = $request->validate(['name' => 'required|max:255']);
        $v['slug'] = Str::slug($v['name']); $v['is_active'] = true;
        BlogCategory::create($v);
        return redirect()->route('admin.blog-categories.index')->with('success', 'Added!');
    }
    public function destroyBlogCategory(BlogCategory $category) { $category->delete(); return redirect()->route('admin.blog-categories.index')->with('success', 'Deleted!'); }

    // Replacement Brands
    public function brands() { return view('admin.brands.index', ['brands' => ReplacementBrand::withCount('parts')->get()]); }
    public function createBrand() { return view('admin.brands.create'); }
    public function storeBrand(Request $request)
    {
        $v = $request->validate(['name' => 'required|max:255', 'description' => 'nullable', 'logo' => 'nullable|image|max:1024']);
        $v['slug'] = Str::slug($v['name']); $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('logo')) $v['logo'] = $request->file('logo')->store('brands', 'public');
        ReplacementBrand::create($v);
        return redirect()->route('admin.brands.index')->with('success', 'Brand added!');
    }
    public function destroyBrand(ReplacementBrand $brand) { $brand->delete(); return redirect()->route('admin.brands.index')->with('success', 'Deleted!'); }
}
