<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(15);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create() { return view('admin.testimonials.create'); }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name' => 'required|max:255', 'review' => 'required',
            'company' => 'nullable|max:255', 'designation' => 'nullable|max:255',
            'rating' => 'required|integer|min:1|max:5', 'photo' => 'nullable|image|max:1024',
        ]);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('photo')) $v['photo'] = $request->file('photo')->store('testimonials', 'public');
        Testimonial::create($v);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added!');
    }

    public function edit(Testimonial $testimonial) { return view('admin.testimonials.edit', compact('testimonial')); }

    public function update(Request $request, Testimonial $testimonial)
    {
        $v = $request->validate([
            'name' => 'required|max:255', 'review' => 'required',
            'company' => 'nullable|max:255', 'designation' => 'nullable|max:255',
            'rating' => 'required|integer|min:1|max:5', 'photo' => 'nullable|image|max:1024',
        ]);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('photo')) $v['photo'] = $request->file('photo')->store('testimonials', 'public');
        $testimonial->update($v);
        return redirect()->route('admin.testimonials.index')->with('success', 'Updated!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Deleted!');
    }
}
