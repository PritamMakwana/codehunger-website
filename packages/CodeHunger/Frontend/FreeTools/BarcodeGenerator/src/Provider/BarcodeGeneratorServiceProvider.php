<?php

namespace CodeHunger\Frontend\FreeTools\BarcodeGenerator\Provider;

use Illuminate\Support\ServiceProvider;

class BarcodeGeneratorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BarcodeGenerator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BarcodeGenerator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BarcodeGenerator/src/Resources/views'), 'barcode');

    }

    public function register() {}
}
