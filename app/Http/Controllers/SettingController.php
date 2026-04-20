<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'clinic_name'     => 'required|string|max:255',
            'clinic_email'    => 'nullable|email',
            'clinic_phone'    => 'nullable|string|max:30',
            'clinic_address'  => 'nullable|string',
            'clinic_hours'    => 'nullable|string',
            'currency'        => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:5',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $keys = ['clinic_name','clinic_email','clinic_phone','clinic_address','clinic_hours','currency','currency_symbol'];
        foreach ($keys as $key) {
            Setting::set($key, $request->input($key));
        }

        if ($request->hasFile('logo')) {
            $old = Setting::get('clinic_logo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('logo')->store('settings', 'public');
            Setting::set('clinic_logo', $path);
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}
