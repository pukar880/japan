<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultstringLength(191);
        //        \URL::forceScheme('https');
        Paginator::useBootstrap();

        View::composer('backend.*', function ($view) {
            $login_role_id = Auth::check() ? Auth::user()->role_id : null;
            $view->with('login_role_id', $login_role_id);
        });
    }
}
