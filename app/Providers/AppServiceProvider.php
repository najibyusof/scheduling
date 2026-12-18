<?php

namespace App\Providers;

use App\Models;
use View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if(Schema::hasTable('models')) {
            $componentsKey = Models::all()->groupBy('components')->keys();
            $components = Models::all()->groupBy('components');

            View::share('componentsKey', $componentsKey);
            View::share('components', $components);
        }
        Schema::defaultStringLength(191);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
