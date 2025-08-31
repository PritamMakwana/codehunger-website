<?php

namespace CodeHunger\Frontend\FreeTools\ImageTools\Provider;

use Illuminate\Support\ServiceProvider;

class ImageToolsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ImageTools/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ImageTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/ImageTools/src/Resources/views'), 'image-tools');
    }

    public function register() {}
}
