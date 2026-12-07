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
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/galleries');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/galleries/' . $filename;
        } elseif (!empty($validated['image_path'])) {
            $imagePath = ltrim(trim($validated['image_path']), '/');
        }

        if (!$imagePath) {
            return back()
                ->withErrors(['image_file' => 'Please upload a photo or provide a valid image path.'])
                ->withInput();
        }

        Gallery::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => !empty($validated['category_label'])
                ? $validated['category_label']
                : ucwords(str_replace('-', ' ', $validated['category'])),
            'image_path' => $imagePath,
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
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $gallery->image_path;

        if ($request->hasFile('image_file')) {
            $this->deleteUploadedGalleryFile($gallery->image_path);

            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/galleries');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/galleries/' . $filename;
        }

        $categoryLabel = $validated['category_label'] ?? null;
        if (empty($categoryLabel)) {
            $categoryLabel = $gallery->category_label ?: ucwords(str_replace('-', ' ', $validated['category']));
        }

        $gallery->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $categoryLabel,
            'image_path' => $imagePath,
            'alt_text' => $validated['title'],
            'sort_order' => $validated['sort_order'] ?? $gallery->sort_order,
            'show_on_home' => $request->boolean('show_on_home'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Gallery item updated.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteUploadedGalleryFile($gallery->image_path);
        $gallery->delete();

        return back()->with('success', 'Gallery photo deleted.');
    }

    private function deleteUploadedGalleryFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'uploads/galleries/')) {
            $fullPath = public_path($normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}