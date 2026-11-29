<?php

namespace App\Providers;

use App\Models\Cutis;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('include.admin.sidebar', function ($view) {
            $view->with('cutiNotifications', Cutis::where('status_cuti', 'Menunggu')->count());
        });
    }
}
