<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        $setting = WebsiteSetting::current();
        return view('settings.background', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = WebsiteSetting::current();
        $old = $setting->toArray();
        $data = $request->validate([
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'background_position' => ['required', 'in:center,top,bottom,left,right'],
            'background_size' => ['required', 'in:cover,contain,auto'],
            'overlay_opacity' => ['required', 'integer', 'min:0', 'max:90'],
        ]);

        if ($request->hasFile('background_image')) {
            if ($setting->background_image) Storage::disk('public')->delete($setting->background_image);
            $data['background_image'] = $request->file('background_image')->store('backgrounds', 'public');
        } else {
            unset($data['background_image']);
        }

        $setting->update($data);
        ActivityLog::record('updated', 'WebsiteSetting', $setting->id, $old, $setting->fresh()->toArray(), null, 'Memperbarui pengaturan background website');
        return back()->with('success', 'Pengaturan background berhasil disimpan.');
    }

    public function reset()
    {
        $setting = WebsiteSetting::current();
        $old = $setting->toArray();
        if ($setting->background_image) Storage::disk('public')->delete($setting->background_image);
        $setting->update([
            'background_image' => null,
            'background_position' => 'center',
            'background_size' => 'cover',
            'overlay_opacity' => 20,
        ]);
        ActivityLog::record('updated', 'WebsiteSetting', $setting->id, $old, $setting->fresh()->toArray(), null, 'Mereset background website ke default');
        return back()->with('success', 'Background dikembalikan ke pengaturan awal.');
    }
}
