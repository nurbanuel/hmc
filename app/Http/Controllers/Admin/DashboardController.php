<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const PANELS = ['talepler', 'abonelik-talepleri', 'mesajlar', 'uyeler'];

    public function __invoke(ResourceRegistry $registry): View
    {
        return view('admin.dashboard', [
            'panels' => collect(self::PANELS)->map(fn (string $key) => [
                'resource' => $resource = $registry->get($key),
                'latest' => $resource->query()->limit(5)->get(),
            ]),
        ]);
    }
}
