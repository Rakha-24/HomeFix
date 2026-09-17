<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = $this->groupedServices();

        return view('pages.services.index', ['categories' => $categories]);
    }

    public function show(Service $service)
    {
        $service->load('faqs', 'projects');

        return view('pages.services.show', [
            'service' => $service,
            'relatedServices' => Service::where('category', $service->category)
                ->whereKeyNot($service->getKey())
                ->orderBy('name')
                ->limit(3)
                ->get(),
            'relatedProjects' => $service->projects()->orderBy('created_at', 'desc')->get(),
        ]);
    }

    private function groupedServices(): array
    {
        $groups = [];

        foreach (Service::CATEGORIES as $key => $label) {
            $groups[$key] = [
                'key' => $key,
                'label' => $label,
                'services' => Service::where('category', $key)->orderBy('name')->get(),
            ];
        }

        return $groups;
    }
}
