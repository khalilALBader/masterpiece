<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
   use Illuminate\Support\Facades\View;
use App\Models\Store;
use Illuminate\Support\Facades\Schema;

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
 

public function boot()
{
    View::composer('*', function ($view) {
        if (session()->has('store_id')) {
            $store = Store::find(session('store_id'));
            $view->with('store', $store);
        } else {
            $view->with('store', null);
        }
    });
}

}