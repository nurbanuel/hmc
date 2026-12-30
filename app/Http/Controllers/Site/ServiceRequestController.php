<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequestForm;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::active()->get();

        return view('site.forms.service-request', [
            'services' => $services->pluck('title', 'id'),
            'selected' => $services->firstWhere('slug', $request->query('hizmet'))?->id,
        ]);
    }

    public function store(ServiceRequestForm $request): RedirectResponse
    {
        ServiceRequest::create($request->payload());

        return to_route('service-requests.create')
            ->with('success', 'Talebiniz alındı. Uzman ekibimiz en kısa sürede sizinle iletişime geçecek.');
    }
}
