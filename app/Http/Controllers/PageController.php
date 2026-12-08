<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use App\Models\Film;
use App\Models\Gallery;
use App\Models\HeroSlider;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    private function getAboutPage()
    {
        try {
            if (Schema::hasTable('about_pages')) {
                return AboutPage::first();
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    public function home()
    {
        $sliders = HeroSlider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $galleries = Gallery::where('is_active', true)
            ->where('show_on_home', true)
            ->orderBy('sort_order')
            ->get();

        if ($galleries->isEmpty()) {
            $galleries = Gallery::where('is_active', true)
                ->orderBy('sort_order')
                ->take(7)
                ->get();
        }

        $films = Film::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        $reviews = Review::where('is_active', true)
            ->where('is_approved', true)
            ->orderBy('sort_order')
            ->get();

        $aboutPage = $this->getAboutPage();

        return view('home', compact('sliders', 'services', 'galleries', 'films', 'reviews', 'aboutPage'));
    }

    public function about()
    {
        $aboutPage = $this->getAboutPage();

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $aboutPhotos = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('about', compact('aboutPage', 'aboutPhotos', 'services'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('services', compact('services'));
    }

    public function gallery()
    {
        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('gallery', compact('galleries'));
    }

    public function films()
    {
        $premiereFilm = Film::where('is_active', true)
            ->where('is_premiere', true)
            ->orderBy('sort_order')
            ->first();

        $films = Film::where('is_active', true)
            ->when($premiereFilm, fn($q) => $q->where('id', '!=', $premiereFilm->id))
            ->orderBy('sort_order')
            ->get();

        return view('films', compact('premiereFilm', 'films'));
    }
}