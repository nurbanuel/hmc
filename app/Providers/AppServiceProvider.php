<?php

namespace App\Providers;

use App\Admin\ResourceRegistry;
use App\Services\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteContent::class);
        $this->app->scoped(ResourceRegistry::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Paginator::defaultView('components.pagination');

        View::composer('*', fn ($view) => $view->with('site', $this->app->make(SiteContent::class)));
    }
}
