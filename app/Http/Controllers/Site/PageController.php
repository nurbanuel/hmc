<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    public function corporate(): View
    {
        return view('site.corporate', [
            'page' => $this->find('kurumsal'),
            'services' => Service::active()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('site.page', ['page' => $this->find($slug)]);
    }

    private function find(string $slug): Page
    {
        return Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }
}
