<?php

namespace CodeHunger\Frontend\FreeTools\BulkTools\Provider;

use Illuminate\Support\ServiceProvider;

class BulkToolsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BulkTools/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BulkTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/BulkTools/src/Resources/views'), 'bulk-tools');

    }

    public function register() {}
}
