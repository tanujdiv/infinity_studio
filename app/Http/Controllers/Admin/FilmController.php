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
            'title' => ['required', 'string', 'max:150'],
            'youtube_id' => ['required', 'string', 'max:255'],
            'category_tag' => ['nullable', 'string', 'max:150'],
            'sub_label' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $youtubeId = $this->extractYoutubeId($validated['youtube_id']);

        if (!$youtubeId) {
            return back()
                ->withErrors(['youtube_id' => 'Please enter a valid YouTube link or 11-character YouTube Video ID.'])
                ->withInput();
        }

        $thumbnailPath = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";

        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $uploadDir = public_path('uploads/films');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'film_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $thumbnailPath = 'uploads/films/' . $filename;
        }

        $isPremiere = $request->boolean('is_premiere', false);

        if ($isPremiere) {
            Film::query()->update([
                'is_premiere' => false,
                'is_featured' => false,
            ]);
        }

        Film::create([
            'title' => $validated['title'],
            'youtube_id' => $youtubeId,
            'category_tag' => $validated['category_tag'] ?? null,
            'sub_label' => $validated['sub_label'] ?? null,
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_premiere' => $isPremiere,
            'is_featured' => $isPremiere,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Film added successfully.');
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'youtube_id' => ['required', 'string', 'max:255'],
            'category_tag' => ['nullable', 'string', 'max:150'],
            'sub_label' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $youtubeId = $this->extractYoutubeId($validated['youtube_id']) ?: $film->youtube_id;

        $thumbnailPath = $film->thumbnail;

        if ($request->hasFile('thumbnail_file')) {
            $this->deleteUploadedFilmThumbnail($film->thumbnail);

            $file = $request->file('thumbnail_file');
            $uploadDir = public_path('uploads/films');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'film_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $thumbnailPath = 'uploads/films/' . $filename;
        } elseif (empty($thumbnailPath) || str_contains((string) $thumbnailPath, 'img.youtube.com/vi/')) {
            $thumbnailPath = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
        }

        $isPremiere = $request->boolean('is_premiere');

        if ($isPremiere) {
            Film::where('id', '!=', $film->id)->update([
                'is_premiere' => false,
                'is_featured' => false,
            ]);
        }

        $film->update([
            'title' => $validated['title'],
            'youtube_id' => $youtubeId,
            'category_tag' => $validated['category_tag'] ?? $film->category_tag,
            'sub_label' => $validated['sub_label'] ?? $film->sub_label,
            'description' => $validated['description'] ?? $film->description,
            'thumbnail' => $thumbnailPath,
            'sort_order' => $validated['sort_order'] ?? $film->sort_order,
            'is_premiere' => $isPremiere,
            'is_featured' => $isPremiere,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Film updated successfully.');
    }

    public function destroy(Film $film)
    {
        $this->deleteUploadedFilmThumbnail($film->thumbnail);
        $film->delete();

        return back()->with('success', 'Film deleted.');
    }

    private function extractYoutubeId(?string $input): ?string
    {
        $value = trim((string) $input);
        if ($value === '') {
            return null;
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $value)) {
            return $value;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?.*v=|embed\/|v\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $value, $matches)) {
            return $matches[1];
        }

        $parts = parse_url($value);
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (!empty($query['v']) && preg_match('/^[a-zA-Z0-9_-]{11}$/', $query['v'])) {
                return $query['v'];
            }
        }

        return null;
    }

    private function deleteUploadedFilmThumbnail(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'uploads/films/')) {
            $fullPath = public_path($normalized);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}