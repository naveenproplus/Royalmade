<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        require_once app_path('Helpers/helper.php');
        
        // Force HTTPS in production to prevent mixed content and session issues
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
