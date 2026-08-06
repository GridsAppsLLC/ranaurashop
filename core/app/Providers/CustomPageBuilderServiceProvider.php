<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Xgenious\PageBuilder\PageBuilderServiceProvider;

class CustomPageBuilderServiceProvider extends PageBuilderServiceProvider
{
    /**
     * Override the parent's registerRoutes to prevent loading default routes
     * We'll register our own routes in AppServiceProvider with landlord/tenant prefixes
     */
    protected function registerRoutes(): void
    {
        // Register API routes only (not web routes)
        Route::group($this->routeConfiguration(), function () {
            $this->loadRoutesFrom(__DIR__ . '/../../vendor/xgenious/xgpagebuilder/routes/api.php');
        });

        // Don't load web.php - we'll handle it in AppServiceProvider with custom prefixes
    }

    public function boot(): void
    {
        parent::boot();

        if ($this->app->runningInConsole()) {
            // Publish page-builder assets to root assets/ directory instead of core/public/
            // Usage: php artisan vendor:publish --tag=page-builder-root-assets --force
            $this->publishes([
                base_path('vendor/xgenious/xgpagebuilder/public') => base_path('../assets/vendor/page-builder'),
            ], 'page-builder-root-assets');
        }
    }
}
