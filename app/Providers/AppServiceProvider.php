<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\About;
use App\Models\Banner;
use App\Models\Post;
use App\Observers\JsonGeneratorObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Setting::observe(JsonGeneratorObserver::class);
        Service::observe(JsonGeneratorObserver::class);
        Product::observe(JsonGeneratorObserver::class);
        Testimonial::observe(JsonGeneratorObserver::class);
        About::observe(JsonGeneratorObserver::class);
        Banner::observe(JsonGeneratorObserver::class);
        Post::observe(JsonGeneratorObserver::class);
    }
}
