<?php

namespace CodeHunger\Frontend\FreeTools\InvoiceGenerator\Provider;

use Illuminate\Support\ServiceProvider;

class InvoiceGeneratorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/InvoiceGenerator/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/InvoiceGenerator/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/InvoiceGenerator/src/Resources/views'), 'invoicegenerator');
    }

    public function register() {}
}
