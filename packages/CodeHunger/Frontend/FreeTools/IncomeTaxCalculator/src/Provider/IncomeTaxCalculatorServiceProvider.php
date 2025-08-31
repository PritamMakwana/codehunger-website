<?php

namespace CodeHunger\Frontend\FreeTools\IncomeTaxCalculator\Provider;

use Illuminate\Support\ServiceProvider;

class IncomeTaxCalculatorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/IncomeTaxCalculator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/IncomeTaxCalculator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/IncomeTaxCalculator/src/Resources/views'), 'incometax-calculator');

    }

    public function register() {}
}
