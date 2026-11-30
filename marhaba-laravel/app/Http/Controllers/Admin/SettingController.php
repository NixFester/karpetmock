<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'store_tagline' => ['required', 'string', 'max:255'],
            'store_profile' => ['required', 'string', 'max:1000'],
            'domain_primary' => ['required', 'string', 'max:120'],
            'domain_secondary' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'whatsapp_display' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'instagram_handle' => ['required', 'string', 'max:80'],
            'instagram_url' => ['required', 'url', 'max:255'],
            'branch_policy' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:300'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'shipping_policy' => ['required', 'string', 'max:150'],
            'gmaps_embed_url' => ['required', 'url', 'starts_with:https://www.google.com/maps/embed', 'max:1000'],
        ]);

        Setting::setMany($validated);

        return back()->with('success', 'Pengaturan toko Marhaba Karpet berhasil disimpan.');
    }
}
