<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1], [
            'brand_name' => 'INFINITY',
            'brand_subname' => 'Studios Lush',
            'logo' => 'logo/logo infinity studio lush.png',
            'phone' => '+91 9315689103',
            'whatsapp' => '+91 9315689103',
            'email' => 'Infinitystudios.solutions@gmail.com',
            'location_text' => 'Delhi NCR & Pan India',
            'offer_badge_text' => 'Flat 20% OFF + 5% Referral Reward',
            'discount_percent' => '20%',
            'referral_percent' => '5%',
            'working_hours' => 'Available 7 days a week: 10:00 AM - 9:00 PM IST',
            'footer_copyright' => '© 2026 Infinity Studios Lush. All Rights Reserved.',
            'footer_tagline' => 'Designed for Luxury Visual Storytelling',
        ]);

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100'],
            'brand_subname' => ['required', 'string', 'max:100'],
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:3072'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'location_text' => ['nullable', 'string', 'max:150'],
            'offer_badge_text' => ['nullable', 'string', 'max:150'],
            'discount_percent' => ['nullable', 'string', 'max:20'],
            'referral_percent' => ['nullable', 'string', 'max:20'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'working_hours' => ['nullable', 'string', 'max:180'],
            'footer_copyright' => ['nullable', 'string', 'max:180'],
            'footer_tagline' => ['nullable', 'string', 'max:180'],
        ]);

        $logoPath = $setting->logo ?? 'logo/logo infinity studio lush.png';

        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $logoPath = 'uploads/settings/' . $filename;
        } elseif (!empty($validated['logo_path'])) {
            $logoPath = ltrim($validated['logo_path'], '/');
        }

        $setting->update([
            'brand_name' => $validated['brand_name'],
            'brand_subname' => $validated['brand_subname'],
            'logo' => $logoPath,
            'phone' => $validated['phone'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'email' => $validated['email'] ?? null,
            'location_text' => $validated['location_text'] ?? null,
            'offer_badge_text' => $validated['offer_badge_text'] ?? null,
            'discount_percent' => $validated['discount_percent'] ?? '20%',
            'referral_percent' => $validated['referral_percent'] ?? '5%',
            'instagram_url' => $validated['instagram_url'] ?? null,
            'youtube_url' => $validated['youtube_url'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'working_hours' => $validated['working_hours'] ?? null,
            'footer_copyright' => $validated['footer_copyright'] ?? null,
            'footer_tagline' => $validated['footer_tagline'] ?? null,
        ]);

        return back()->with('success', 'Logo and studio settings updated successfully.');
    }
}