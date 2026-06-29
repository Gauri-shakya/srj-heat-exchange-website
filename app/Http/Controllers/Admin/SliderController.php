<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index() { return view('admin.sliders.index', ['sliders' => Slider::orderBy('order')->get()]); }
    public function create() { return view('admin.sliders.create'); }

    public function store(Request $request)
    {
        $v = $request->validate(['title' => 'required|max:255', 'subtitle' => 'nullable', 'image' => 'required|image|max:2048', 'btn_text' => 'nullable|max:255', 'btn_link' => 'nullable|max:255']);
        $v['is_active'] = $request->has('is_active');
        $v['image'] = $request->file('image')->store('sliders', 'public');
        Slider::create($v);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider added!');
    }

    public function edit(Slider $slider) { return view('admin.sliders.edit', compact('slider')); }

    public function update(Request $request, Slider $slider)
    {
        $v = $request->validate(['title' => 'required|max:255', 'subtitle' => 'nullable', 'image' => 'nullable|image|max:2048', 'btn_text' => 'nullable|max:255', 'btn_link' => 'nullable|max:255']);
        $v['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('sliders', 'public');
        $slider->update($v);
        return redirect()->route('admin.sliders.index')->with('success', 'Updated!');
    }

    public function destroy(Slider $slider) { $slider->delete(); return redirect()->route('admin.sliders.index')->with('success', 'Deleted!'); }
}
