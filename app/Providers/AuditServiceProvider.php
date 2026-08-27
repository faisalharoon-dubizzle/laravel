<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('audit.logger', function ($app) {
            // return new \App\Services\AuditLogger();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    // Deferred Provider
    public function provides(): array
    {
        return ['audit.logger'];
    }
}
