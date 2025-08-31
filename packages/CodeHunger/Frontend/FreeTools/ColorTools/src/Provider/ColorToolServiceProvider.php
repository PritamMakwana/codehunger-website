<?php

namespace CodeHunger\Frontend\FreeTools\ColorTools\Provider;

use Illuminate\Support\ServiceProvider;

class ColorToolServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ColorTools/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ColorTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ColorTools/src/Resources/views'), 'color-tools');
    }

    public function register() {}
}
