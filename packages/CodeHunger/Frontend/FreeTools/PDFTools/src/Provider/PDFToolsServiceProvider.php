<?php

namespace CodeHunger\Frontend\FreeTools\PDFTools\Provider;

use Illuminate\Support\ServiceProvider;

class PDFToolsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PDFTools/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PDFTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PDFTools/src/Resources/views'), 'pdf-tools');
    }

    public function register() {}
}
