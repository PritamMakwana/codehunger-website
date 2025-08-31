<?php

namespace CodeHunger\Admin\Dashboard\Provider;

use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Dashboard/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Dashboard/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Dashboard/src/Resources/views'), 'dashboard');
    }

    public function register()
    {
    }
}
