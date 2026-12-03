<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:6144'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $validated['image_path'] ?? null;
        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('galleries', 'public');
            $imagePath = 'storage/' . $stored;
        }

        if (!$imagePath) {
            return back()->withErrors(['image_file' => 'Please upload a photo or provide an image path.'])->withInput();
        }

        Gallery::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $validated['category_label'] ?: ucwords(str_replace('-', ' ', $validated['category'])),
            'image_path' => ltrim($imagePath, '/'),
            'alt_text' => $validated['title'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'show_on_home' => $request->boolean('show_on_home'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Gallery photo added successfully.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $validated['category_label'] ?: ucwords(str_replace('-', ' ', $validated['category'])),
            'sort_order' => $validated['sort_order'] ?? $gallery->sort_order,
            'show_on_home' => $request->boolean('show_on_home'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Gallery item updated.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return back()->with('success', 'Gallery photo deleted.');
    }
}