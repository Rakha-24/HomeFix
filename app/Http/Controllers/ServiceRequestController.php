<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest as StoreServiceRequestRequest;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\ServiceRequest;

class ServiceRequestController extends Controller
{
    public function create()
    {
        return view('pages.request-service', [
            'services' => Service::orderBy('category')->orderBy('name')->get(),
            'serviceAreas' => ServiceArea::active()->orderBy('name')->get(),
            'preselectedSlug' => request()->query('service'),
        ]);
    }

    public function store(StoreServiceRequestRequest $request)
    {
        $data = $request->validated();

        $service = null;

        if (! empty($data['service_id'])) {
            $service = Service::find($data['service_id']);
        }

        $data['service_type'] = $service?->name ?? ($data['service_type'] ?? null);
        $data['status'] = ServiceRequest::STATUS_NEW;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('service-requests', 'public');
        }

        unset($data['attachment']);

        ServiceRequest::create($data);

        return redirect()
            ->route('thank-you')
            ->with('status', 'success')
            ->with('statusMessage', 'Your service request has been received.');
    }
}
