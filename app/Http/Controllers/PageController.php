<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', [
            'serviceCount' => Service::count(),
            'projectCount' => Project::count(),
            'featuredServices' => Service::featured()->orderBy('name')->get(),
        ]);
    }

    public function howItWorks()
    {
        return view('pages.how-it-works', [
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function thankYou()
    {
        return view('pages.thank-you');
    }
}
