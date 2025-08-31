<?php

namespace CodeHunger\Admin\Admins\Provider;

use Illuminate\Support\ServiceProvider;

class AdminsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Admins/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Admins/src/Resources/views'), 'admins');
    }

    public function register()
    {
    }
}
