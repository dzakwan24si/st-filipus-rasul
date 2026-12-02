<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MediaStorage;
use Illuminate\Http\Request;

class CmsLandingController extends Controller
{
    public function edit()
    {
        return view('admin.cms.landing-page', [
            'settings' => SiteSetting::allCached(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'parish_name' => ['required', 'string', 'max:255'],
            'diocese_name' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string'],
            'hero_cta_text' => ['nullable', 'string', 'max:100'],
            'hero_cta_secondary_text' => ['nullable', 'string', 'max:100'],
            'hero_image' => ['nullable', 'image', 'max:5120'],

            'about_title' => ['required', 'string', 'max:255'],
            'about_content' => ['nullable', 'string'],
            'vision_text' => ['nullable', 'string'],
            'mission_text' => ['nullable', 'string'],
            'pastor_name' => ['nullable', 'string', 'max:255'],
            'pastor_role' => ['nullable', 'string', 'max:255'],
            'pastor_quote' => ['nullable', 'string'],
            'about_image' => ['nullable', 'image', 'max:5120'],
            'pastor_image' => ['nullable', 'image', 'max:5120'],

            'contact_address' => ['nullable', 'string'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'contact_whatsapp' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'secretariat_hours' => ['nullable', 'string', 'max:255'],
            'maps_embed_url' => ['nullable', 'string'],
            'maps_link_url' => ['nullable', 'string', 'max:500'],
            'footer_text' => ['nullable', 'string'],
        ]);

        $groups = [
            'site_name' => 'hero',
            'parish_name' => 'hero',
            'diocese_name' => 'hero',
            'tagline' => 'hero',
            'hero_badge' => 'hero',
            'hero_title' => 'hero',
            'hero_subtitle' => 'hero',
            'hero_cta_text' => 'hero',
            'hero_cta_secondary_text' => 'hero',

            'about_title' => 'about',
            'about_content' => 'about',
            'vision_text' => 'about',
            'mission_text' => 'about',
            'pastor_name' => 'about',
            'pastor_role' => 'about',
            'pastor_quote' => 'about',

            'contact_address' => 'contact',
            'contact_phone' => 'contact',
            'contact_whatsapp' => 'contact',
            'contact_email' => 'contact',
            'secretariat_hours' => 'contact',
            'maps_embed_url' => 'contact',
            'maps_link_url' => 'contact',
            'footer_text' => 'contact',
        ];

        foreach ($groups as $key => $group) {
            if (array_key_exists($key, $validated)) {
                SiteSetting::set($key, $validated[$key] ?? '', $group);
            }
        }

        SiteSetting::set('show_public_stats', $request->boolean('show_public_stats') ? '1' : '0', 'contact');

        foreach (['hero_image' => 'hero', 'about_image' => 'about', 'pastor_image' => 'about'] as $fileKey => $group) {
            if ($request->hasFile($fileKey)) {
                $old = SiteSetting::get($fileKey);
                MediaStorage::delete($old, 'cms/');
                $path = MediaStorage::storeImage($request->file($fileKey), 'cms');
                SiteSetting::set($fileKey, $path, $group);
            }
        }

        return back()->with('success', 'Konten & foto Landing Page berhasil diperbarui dan langsung aktif di website.');
    }
}
