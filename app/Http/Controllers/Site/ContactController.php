<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageForm;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('site.forms.contact');
    }

    public function store(ContactMessageForm $request): RedirectResponse
    {
        ContactMessage::create($request->payload());

        return to_route('contact.create')->with('success', 'Mesajınız bize ulaştı. Teşekkür ederiz.');
    }
}
