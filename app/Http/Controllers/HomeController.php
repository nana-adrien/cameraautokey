<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\Pricing;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'services' => Service::active()->get(),
            'testimonials' => Testimonial::where('is_published', true)->latest()->take(6)->get(),
            'brands' => Brand::active()->get()->groupBy('category'),
            'pricing' => Pricing::options(),
            'faqs' => Faq::where('is_published', true)->orderBy('position')->take(5)->get(),
        ]);
    }
}
