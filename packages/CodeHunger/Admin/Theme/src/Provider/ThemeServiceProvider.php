<?php

namespace CodeHunger\Admin\Theme\Provider;

use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Theme/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Theme/src/Resources/views'), 'theme');
    }

    public function register()
    {
    }
}
