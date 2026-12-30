<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('site.services.index', ['services' => Service::active()->get()]);
    }

    public function show(string $slug): View
    {
        $services = Service::active()->get();

        return view('site.services.show', [
            'service' => $services->firstWhere('slug', $slug) ?? abort(404),
            'services' => $services,
        ]);
    }
}
