<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'services' => Service::orderBy('category')->orderBy('name')->get(),
            'featuredServices' => Service::featured()->orderBy('name')->get(),
            'featuredProjects' => Project::featured()->with('service')->get(),
            'testimonials' => Testimonial::featured()->get(),
            'testimonialCount' => Testimonial::count(),
            'serviceAreas' => ServiceArea::active()->orderBy('name')->get(),
        ]);
    }
}
