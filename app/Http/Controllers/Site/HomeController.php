<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'services' => Service::active()->get(),
            'steps' => ProcessStep::active()->get(),
            'posts' => Post::published()->reorder()->orderByDesc('is_featured')->latest('published_at')->limit(2)->get(),
        ]);
    }
}
