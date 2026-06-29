<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = ['site_name','phone','phone2','email','email2','address','facebook','instagram','twitter','youtube','pinterest','linkedin','whatsapp','logo','favicon','footer_text','google_map_embed', 'about_title', 'about_content', 'about_vision', 'about_engineering', 'about_quality'];
        foreach ($keys as $key) {
            if ($request->hasFile($key)) {
                Setting::set($key, $request->file($key)->store('settings', 'public'));
            } elseif ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }
        return redirect()->back()->with('success', 'Settings updated!');
    }
}
