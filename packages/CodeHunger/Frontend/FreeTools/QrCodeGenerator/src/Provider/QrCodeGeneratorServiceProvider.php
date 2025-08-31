<?php

namespace CodeHunger\Frontend\FreeTools\QrCodeGenerator\Provider;

use Illuminate\Support\ServiceProvider;

class QrCodeGeneratorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/QrCodeGenerator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/QrCodeGenerator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/QrCodeGenerator/src/Resources/views'), 'qrcode');

    }

    public function register() {}
}
