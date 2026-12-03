<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (Schema::hasTable('site_settings')) {
            View::share('siteSettings', SiteSetting::first());
        }

        if (Schema::hasTable('services')) {
            View::share('navServices', Service::where('is_active', true)->orderBy('sort_order')->get());
        }
    }
}