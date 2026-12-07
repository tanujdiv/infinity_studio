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
            'couple_or_event' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'duration' => ['nullable', 'string', 'max:40'],
            'youtube_input' => ['nullable', 'string', 'max:255'],
            'youtube_id' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $rawVideo = $validated['youtube_input'] ?? $validated['youtube_id'] ?? '';
        $youtubeId = $this->extractYoutubeId($rawVideo);

        if (!$youtubeId) {
            return back()
                ->withErrors(['youtube_input' => 'Please enter a valid YouTube link or YouTube Video ID.'])
                ->withInput();
        }

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $uploadDir = public_path('uploads/films');

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'film_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $thumbnailPath = 'uploads/films/' . $filename;
        } elseif (!empty($validated['thumbnail'])) {
            $thumbnailPath = ltrim(trim($validated['thumbnail']), '/');
        } else {
            $thumbnailPath = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
        }

        Film::create([
            'title' => $validated['title'],
            'couple_or_event' => $validated['couple_or_event'] ?? null,
            'location' => $validated['location'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'youtube_id' => $youtubeId,
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Film added successfully.');
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'couple_or_event' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'duration' => ['nullable', 'string', 'max:40'],
            'youtube_input' => ['nullable', 'string', 'max:255'],
            'youtube_id' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $rawVideo = $validated['youtube_input'] ?? $validated['youtube_id'] ?? $film->youtube_id;
        $youtubeId = $this->extractYoutubeId($rawVideo) ?: $film->youtube_id;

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

        $film->update([
            'title' => $validated['title'],
            'couple_or_event' => $validated['couple_or_event'] ?? $film->couple_or_event,
            'location' => $validated['location'] ?? $film->location,
            'duration' => $validated['duration'] ?? $film->duration,
            'youtube_id' => $youtubeId,
            'description' => $validated['description'] ?? $film->description,
            'thumbnail' => $thumbnailPath,
            'sort_order' => $validated['sort_order'] ?? $film->sort_order,
            'is_featured' => $request->boolean('is_featured'),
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

        // Already a standard 11-char YouTube ID
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $value)) {
            return $value;
        }

        // Standard watch?v=, youtu.be/, embed/, shorts/, live/ URLs
        if (preg_match('/(?:youtube\.com\/(?:watch\?.*v=|embed\/|v\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $value, $matches)) {
            return $matches[1];
        }

        // Fallback query string check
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