<?php

namespace CodeHunger\Frontend\FreeTools\UpworkCalculator\Provider;

use Illuminate\Support\ServiceProvider;

class UpworkCalculatorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpworkCalculator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpworkCalculator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/UpworkCalculator/src/Resources/views'), 'upworkcalculator');
    }

    public function register() {}
}
