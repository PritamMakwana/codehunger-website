<?php

namespace CodeHunger\Frontend\FreeTools\StripeCalculator\Provider;

use Illuminate\Support\ServiceProvider;

class StripeCalculatorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/StripeCalculator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/StripeCalculator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/StripeCalculator/src/Resources/views'), 'stripecalculator');
    }

    public function register() {}
}
