<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.sliders.index', compact('sliders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:120'],
            'heading_prefix' => ['nullable', 'string', 'max:120'],
            'heading_highlight' => ['nullable', 'string', 'max:120'],
            'heading_suffix' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:30480'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_route' => ['nullable', 'string', 'max:80'],
            'cta_icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'slider_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sliders'), $filename);
            $imagePath = 'uploads/sliders/' . $filename;
        } elseif (!empty($validated['image_path'])) {
            $imagePath = ltrim(trim($validated['image_path']), '/');
        }

        if (!$imagePath) {
            return back()
                ->withErrors(['image_file' => 'Please upload a slider image or enter a valid image path.'])
                ->withInput();
        }

        HeroSlider::create([
            'badge_text' => $validated['badge_text'] ?? null,
            'heading_prefix' => $validated['heading_prefix'] ?? null,
            'heading_highlight' => $validated['heading_highlight'] ?? null,
            'heading_suffix' => $validated['heading_suffix'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_route' => $validated['cta_route'] ?? null,
            'cta_icon' => $validated['cta_icon'] ?? 'fa-gem',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Hero slider added successfully.');
    }

    public function update(Request $request, HeroSlider $slider)
    {
        $validated = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:120'],
            'heading_prefix' => ['nullable', 'string', 'max:120'],
            'heading_highlight' => ['nullable', 'string', 'max:120'],
            'heading_suffix' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:30480'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_route' => ['nullable', 'string', 'max:80'],
            'cta_icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $slider->image_path;

        if ($request->hasFile('image_file')) {
            $this->deleteUploadedFile($slider->image_path);

            $file = $request->file('image_file');
            $filename = 'slider_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sliders'), $filename);
            $imagePath = 'uploads/sliders/' . $filename;
        } elseif (!empty($validated['image_path'])) {
            $imagePath = ltrim(trim($validated['image_path']), '/');
        }

        $slider->update([
            'badge_text' => array_key_exists('badge_text', $validated) ? $validated['badge_text'] : $slider->badge_text,
            'heading_prefix' => array_key_exists('heading_prefix', $validated) ? $validated['heading_prefix'] : $slider->heading_prefix,
            'heading_highlight' => array_key_exists('heading_highlight', $validated) ? $validated['heading_highlight'] : $slider->heading_highlight,
            'heading_suffix' => array_key_exists('heading_suffix', $validated) ? $validated['heading_suffix'] : $slider->heading_suffix,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $slider->description,
            'image_path' => $imagePath,
            'cta_text' => array_key_exists('cta_text', $validated) ? $validated['cta_text'] : $slider->cta_text,
            'cta_route' => array_key_exists('cta_route', $validated) ? $validated['cta_route'] : $slider->cta_route,
            'cta_icon' => $validated['cta_icon'] ?? $slider->cta_icon ?? 'fa-gem',
            'sort_order' => $validated['sort_order'] ?? $slider->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Hero slider updated successfully.');
    }

    public function destroy(HeroSlider $slider)
    {
        $this->deleteUploadedFile($slider->image_path);
        $slider->delete();

        return back()->with('success', 'Hero slider deleted.');
    }

    private function deleteUploadedFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'uploads/sliders/')) {
            $fullPath = public_path($normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}