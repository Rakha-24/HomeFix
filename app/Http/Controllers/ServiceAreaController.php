<?php

namespace App\Http\Controllers;

use App\Models\ServiceArea;

class ServiceAreaController extends Controller
{
    public function index()
    {
        return view('pages.service-areas.index', [
            'areas' => ServiceArea::active()->orderBy('name')->get(),
        ]);
    }
}
