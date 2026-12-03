<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.films.index', compact('films'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category_tag' => ['nullable', 'string', 'max:100'],
            'sub_label' => ['nullable', 'string', 'max:100'],
            'youtube_id' => ['required', 'string', 'max:50'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $thumbPath = $validated['thumbnail'] ?? 'gallery/image_1.jpg.jpeg';
        if ($request->hasFile('thumbnail_file')) {
            $stored = $request->file('thumbnail_file')->store('films', 'public');
            $thumbPath = 'storage/' . $stored;
        }

        if ($request->boolean('is_premiere')) {
            Film::query()->update(['is_premiere' => false]);
        }

        Film::create([
            'title' => $validated['title'],
            'category_tag' => $validated['category_tag'] ?? 'Wedding Film',
            'sub_label' => $validated['sub_label'] ?? null,
            'youtube_id' => trim($validated['youtube_id']),
            'thumbnail' => ltrim($thumbPath, '/'),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_premiere' => $request->boolean('is_premiere'),
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Cinematic film added successfully.');
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'youtube_id' => ['required', 'string', 'max:50'],
            'category_tag' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->boolean('is_premiere')) {
            Film::where('id', '!=', $film->id)->update(['is_premiere' => false]);
        }

        $film->update([
            'title' => $validated['title'],
            'youtube_id' => trim($validated['youtube_id']),
            'category_tag' => $validated['category_tag'] ?? $film->category_tag,
            'sort_order' => $validated['sort_order'] ?? $film->sort_order,
            'is_premiere' => $request->boolean('is_premiere'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Film updated.');
    }

    public function destroy(Film $film)
    {
        $film->delete();

        return back()->with('success', 'Film deleted.');
    }
}