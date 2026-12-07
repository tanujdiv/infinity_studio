<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number_label' => ['nullable', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'icon' => ['nullable', 'string', 'max:80'],
            'short_description' => ['nullable', 'string', 'max:400'],
            'description' => ['nullable', 'string', 'max:1500'],
            'features_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'image' => ['nullable', 'string', 'max:255'],
            'theme_variant' => ['nullable', 'in:dark,light'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = !empty($validated['image'])
            ? ltrim(trim($validated['image']), '/')
            : 'gallery/image_1.jpg.jpeg';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/services');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'service_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        $features = collect(preg_split('/\r\n|\r|\n|,/', (string) ($validated['features_text'] ?? '')))
            ->map(fn($item) => trim($item))
            ->filter()
            ->values()
            ->toArray();

        $rawSlugSource = !empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slugBase = Str::slug($rawSlugSource);
        $slug = $slugBase ?: 'service-' . time();

        if (Service::where('slug', $slug)->exists()) {
            $slug .= '-' . rand(10, 99);
        }

        Service::create([
            'number_label' => $validated['number_label'] ?? '09',
            'slug' => $slug,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'tagline' => $validated['tagline'] ?? $validated['title'],
            'icon' => $validated['icon'] ?? 'fa-solid fa-camera',
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'image' => $imagePath,
            'theme_variant' => $validated['theme_variant'] ?? 'dark',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Service added successfully.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'icon' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1500'],
            'features_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'theme_variant' => ['nullable', 'in:dark,light'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $service->image;

        if ($request->hasFile('image_file')) {
            $this->deleteUploadedServiceFile($service->image);

            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/services');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'service_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        $features = collect(preg_split('/\r\n|\r|\n|,/', (string) ($validated['features_text'] ?? '')))
            ->map(fn($item) => trim($item))
            ->filter()
            ->values()
            ->toArray();

        $service->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? $service->subtitle,
            'tagline' => $validated['tagline'] ?? $service->tagline,
            'icon' => $validated['icon'] ?? $service->icon,
            'description' => $validated['description'] ?? $service->description,
            'features' => !empty($features) ? $features : $service->features,
            'image' => $imagePath,
            'theme_variant' => $validated['theme_variant'] ?? $service->theme_variant,
            'sort_order' => $validated['sort_order'] ?? $service->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $this->deleteUploadedServiceFile($service->image);
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }

    private function deleteUploadedServiceFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'uploads/services/')) {
            $fullPath = public_path($normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}