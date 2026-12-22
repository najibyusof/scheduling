<?php

namespace App\Providers;

use App\Models;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        if ($this->app->runningInConsole()) {
            DevCommands::artisan('serve --port='.config('app.serve_port', 8000), 'server');
        }

        try {
            if (Schema::hasTable('models')) {
                $orderedModels = Models::orderBy('component_no')->orderBy('sub_components_no')->orderBy('id')->get();
                $componentsKey = $orderedModels->groupBy('components')->keys();
                $components = $orderedModels->groupBy('components');

                View::share('componentsKey', $componentsKey);
                View::share('components', $components);
            }
        } catch (\Throwable $e) {
            // Do not block console commands or bootstrap when the database is unavailable.
        }
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
