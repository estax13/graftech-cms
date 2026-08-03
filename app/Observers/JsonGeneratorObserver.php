<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\About;
use App\Models\Banner;
use App\Models\Post;

class JsonGeneratorObserver
{
    public function generateAllJson()
    {
        $data = [
            'settings' => Setting::first(),
            'services' => Service::orderBy('display_order')->get(),
            'products' => Product::with('category')->orderBy('display_order')->get(),
            'testimonials' => Testimonial::orderBy('id', 'desc')->get(),
            'about' => About::first(),
            'banners' => Banner::where('is_active', true)->get(),
            'posts' => Post::where('is_published', true)->orderBy('created_at', 'desc')->get(),
        ];

        Storage::disk('public')->put('api/data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function created($model)
    {
        $this->generateAllJson();
    }

    public function updated($model)
    {
        $this->generateAllJson();
    }

    public function deleted($model)
    {
        $this->generateAllJson();
    }
}
