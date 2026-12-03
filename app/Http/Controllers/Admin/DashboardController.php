<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use App\Models\Gallery;
use App\Models\HeroSlider;
use App\Models\Review;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'bookings_total' => Booking::count(),
            'bookings_new' => Booking::where('status', 'new')->count(),
            'bookings_confirmed' => Booking::where('status', 'confirmed')->count(),
            'services_count' => Service::count(),
            'gallery_count' => Gallery::count(),
            'films_count' => Film::count(),
            'reviews_count' => Review::count(),
            'sliders_count' => HeroSlider::count(),
        ];

        // Last 6 months booking trend for Line Chart
        $months = collect(range(5, 0))->map(function ($i) {
            return Carbon::now()->subMonths($i);
        });

        $monthlyLabels = $months->map(fn($date) => $date->format('M Y'))->toArray();

        $rawBookings = Booking::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $monthlyBookingCounts = $months->map(function ($date) use ($rawBookings) {
            return (int) ($rawBookings[$date->format('Y-m')] ?? 0);
        })->toArray();

        // Gallery category breakdown for Doughnut Chart
        $galleryByCategory = Gallery::select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryLabels = $galleryByCategory->keys()->map(fn($c) => ucfirst($c))->toArray();
        $categoryCounts = $galleryByCategory->values()->map(fn($v) => (int) $v)->toArray();

        if (empty($categoryLabels)) {
            $categoryLabels = ['Wedding', 'Pre-Wedding', 'Parties', 'Details'];
            $categoryCounts = [0, 0, 0, 0];
        }

        // Booking status breakdown for Bar Chart
        $statusCounts = [
            'New' => Booking::where('status', 'new')->count(),
            'Contacted' => Booking::where('status', 'contacted')->count(),
            'Confirmed' => Booking::where('status', 'confirmed')->count(),
            'Cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        $recentBookings = Booking::latest()->take(6)->get();
        $recentReviews = Review::latest()->take(4)->get();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyLabels',
            'monthlyBookingCounts',
            'categoryLabels',
            'categoryCounts',
            'statusCounts',
            'recentBookings',
            'recentReviews'
        ));
    }
}