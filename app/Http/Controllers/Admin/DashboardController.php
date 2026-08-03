<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        $servicesCount = Service::count();
        $productsCount = Product::count();
        $testimonialsCount = Testimonial::count();
        $messagesCount = Message::count();

        return view('dashboard', compact('servicesCount', 'productsCount', 'testimonialsCount', 'messagesCount'));
    }
}
