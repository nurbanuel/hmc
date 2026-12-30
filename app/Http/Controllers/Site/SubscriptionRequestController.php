<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionRequestForm;
use App\Models\SubscriptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionRequestController extends Controller
{
    public function create(): View
    {
        return view('site.forms.subscription');
    }

    public function store(SubscriptionRequestForm $request): RedirectResponse
    {
        SubscriptionRequest::create($request->payload());

        return to_route('subscription-requests.create')
            ->with('success', 'Abonelik talebiniz alındı. Size özel teklifimizi en kısa sürede ileteceğiz.');
    }
}
