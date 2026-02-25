<?php

namespace Workdo\Grn\Providers;

use Illuminate\Support\ServiceProvider;

class GrnServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'grn');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
