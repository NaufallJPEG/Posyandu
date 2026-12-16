<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;
use App\Models\WebsiteSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        View::composer('*', function ($view) {
            try {
                $view->with('siteSetting', WebsiteSetting::current());
            } catch (\Throwable $e) {
                $view->with('siteSetting', null);
            }
        });
    }
}
