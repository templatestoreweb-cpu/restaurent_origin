<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private array $groups = ['general', 'seo', 'payments', 'orders', 'reservations', 'email', 'social', 'appearance'];

    public function index(string $group = 'general'): View
    {
        if (! in_array($group, $this->groups)) abort(404);

        $settings = Setting::where('group', $group)->get()->keyBy('key');

        return view('admin.settings.index', compact('settings', 'group'));
    }

    public function update(Request $request, string $group)
    {
        if (! in_array($group, $this->groups)) abort(404);

        $settings = $request->except(['_token', '_method']);

        foreach ($settings as $key => $value) {
            // Handle file uploads
            if ($request->hasFile($key)) {
                $value = $request->file($key)->store("settings/{$group}", 'public');
            }

            Setting::set($key, is_array($value) ? json_encode($value) : $value);
        }

        // Clear all settings cache
        Cache::flush();

        return back()->with('success', 'Settings saved successfully!');
    }
}
