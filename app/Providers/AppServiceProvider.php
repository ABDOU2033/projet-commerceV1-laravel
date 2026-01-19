<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Services\FormatagePrixService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FormatagePrixService::class, function ($app) {
            $devise = config('tarification.devise', 'TND');
            $tva = (float) config('tarification.TVA', 0.19);
            return new FormatagePrixService($devise, $tva);
        });
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}