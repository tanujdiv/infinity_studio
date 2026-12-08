<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    public function edit()
    {
        $aboutPage = AboutPage::first() ?? new AboutPage([
            'pillars' => AboutPage::defaultPillars(),
            'process_steps' => AboutPage::defaultProcessSteps(),
        ]);

        return view('admin.about.edit', compact('aboutPage'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'banner_badge' => 'nullable|string|max:150',
            'banner_title_prefix' => 'nullable|string|max:150',
            'banner_title_highlight' => 'nullable|string|max:150',
            'banner_subtitle' => 'nullable|string|max:1000',

            'genesis_badge' => 'nullable|string|max:150',
            'genesis_heading_prefix' => 'nullable|string|max:150',
            'genesis_heading_highlight' => 'nullable|string|max:150',
            'genesis_paragraph_1' => 'nullable|string|max:2000',
            'genesis_paragraph_2' => 'nullable|string|max:2000',

            'stat_1_value' => 'nullable|string|max:50',
            'stat_1_label' => 'nullable|string|max:120',
            'stat_2_value' => 'nullable|string|max:50',
            'stat_2_label' => 'nullable|string|max:120',
            'stat_3_value' => 'nullable|string|max:50',
            'stat_3_label' => 'nullable|string|max:120',

            'pillars_badge' => 'nullable|string|max:150',
            'pillars_heading' => 'nullable|string|max:150',
            'pillars' => 'nullable|array',
            'pillars.*.title' => 'nullable|string|max:150',
            'pillars.*.description' => 'nullable|string|max:1000',

            'process_badge' => 'nullable|string|max:150',
            'process_heading' => 'nullable|string|max:150',
            'process_steps' => 'nullable|array',
            'process_steps.*.title' => 'nullable|string|max:150',
            'process_steps.*.description' => 'nullable|string|max:1000',

            'privilege_badge' => 'nullable|string|max:150',
            'privilege_heading_prefix' => 'nullable|string|max:150',
            'privilege_heading_highlight' => 'nullable|string|max:150',
            'privilege_subheadline' => 'nullable|string|max:255',
            'privilege_description' => 'nullable|string|max:2000',
            'privilege_tagline' => 'nullable|string|max:255',
        ]);

        // Strip any icon key so icons always stay on their fixed defaults
        $cleanPillars = [];
        foreach (($validated['pillars'] ?? AboutPage::defaultPillars()) as $item) {
            $cleanPillars[] = [
                'title' => $item['title'] ?? '',
                'description' => $item['description'] ?? '',
            ];
        }
        $validated['pillars'] = $cleanPillars;

        $aboutPage = AboutPage::first() ?? new AboutPage();
        $aboutPage->fill($validated);
        $aboutPage->save();

        return redirect()->back()->with('success', 'About page content updated successfully.');
    }
}