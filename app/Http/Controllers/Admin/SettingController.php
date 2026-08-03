<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first() ?? new Setting();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first() ?? new Setting();

        $data = $request->except(['logo', 'favicon']);

        if ($request->hasFile('logo')) {
            if ($setting->logo_path) Storage::disk('public')->delete($setting->logo_path);
            $data['logo_path'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($setting->favicon_path) Storage::disk('public')->delete($setting->favicon_path);
            $data['favicon_path'] = $request->file('favicon')->store('settings', 'public');
        }

        if (!$setting->exists) {
            Setting::create($data);
        } else {
            $setting->update($data);
        }

        return redirect()->back()->with('success', 'Configurações atualizadas com sucesso.');
    }
}
