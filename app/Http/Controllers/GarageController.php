<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Support\Garage;
use Illuminate\View\View;

/** Mini-site du garage 3K AUTO SERVICES (contenus : config/garage.php). */
class GarageController extends Controller
{
    public function home(): View
    {
        return view('pages.garage.home', ['testimonials' => Testimonial::published()->forCompany('3k')->take(6)->get()]);
    }

    public function gallery(): View
    {
        return view('pages.garage.gallery', ['groups' => Garage::gallery()]);
    }

    public function faq(): View
    {
        return view('pages.garage.faq');
    }

    public function service(string $slug): View
    {
        $service = Garage::service($slug);
        abort_unless($service, 404);

        return view('pages.garage.service', [
            'slug' => $slug,
            'service' => $service,
            'others' => collect(Garage::services())->except($slug),
        ]);
    }
}
