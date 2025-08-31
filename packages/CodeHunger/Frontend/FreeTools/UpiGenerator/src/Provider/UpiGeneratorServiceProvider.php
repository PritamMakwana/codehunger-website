<?php

namespace CodeHunger\Frontend\FreeTools\UpiGenerator\Provider;

use Illuminate\Support\ServiceProvider;

class UpiGeneratorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpiGenerator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpiGenerator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpiGenerator/src/Resources/views'), 'upi');

    }

    public function register() {}
}
