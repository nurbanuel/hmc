<?php

namespace App\Http\Middleware;

use App\Admin\ResourceRegistry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareAdminNavigation
{
    public function __construct(private readonly ResourceRegistry $registry) {}

    public function handle(Request $request, Closure $next): Response
    {
        View::share('registry', $this->registry);

        return $next($request);
    }
}
