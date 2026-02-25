<?php

namespace Workdo\Po\Providers;

use Illuminate\Support\ServiceProvider;

class PoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register bindings here later if needed
    }

    public function boot(): void
    {
        // 1) Load routes
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');

        // 2) Load views (module views will be in src/Resources/views)
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'po');

        // 3) Load migrations (module migrations will be in src/Database/Migrations)
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        // 4) Load translations (optional, but keep same pattern)
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'po');  
    }
}
