<?php

namespace CodeHunger\Frontend\FreeTools\GstCalculator\Provider;

use Illuminate\Support\ServiceProvider;

class GstCalculatorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/GstCalculator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/GstCalculator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/GstCalculator/src/Resources/views'), 'gst-calculator');

    }

    public function register() {}
}
