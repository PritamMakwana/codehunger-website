<?php

namespace CodeHunger\Admin\Roles\Provider;

use Illuminate\Support\ServiceProvider;

class RolesServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Roles/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Roles/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Roles/src/Resources/views'), 'roles');
    }

    public function register()
    {
    }
}
