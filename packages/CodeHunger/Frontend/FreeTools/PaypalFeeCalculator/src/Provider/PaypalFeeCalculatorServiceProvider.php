<?php

namespace CodeHunger\Frontend\FreeTools\PaypalFeeCalculator\Provider;

use Illuminate\Support\ServiceProvider;

class PaypalFeeCalculatorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PaypalFeeCalculator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PaypalFeeCalculator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PaypalFeeCalculator/src/Resources/views'), 'paypalfeecalculator');

    }

    public function register() {}
}
