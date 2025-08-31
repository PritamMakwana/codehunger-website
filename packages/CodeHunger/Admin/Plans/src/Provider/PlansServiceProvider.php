<?php

namespace CodeHunger\Admin\Plans\Provider;

use Illuminate\Support\ServiceProvider;

class PlansServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Plans/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Plans/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Plans/src/Resources/views'), 'plans');
    }

    public function register()
    {
    }
}
