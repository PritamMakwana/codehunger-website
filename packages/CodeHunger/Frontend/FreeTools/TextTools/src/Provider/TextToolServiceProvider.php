<?php

namespace CodeHunger\Frontend\FreeTools\TextTools\Provider;

use Illuminate\Support\ServiceProvider;

class TextToolServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WebsiTextToolsteAudit/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/TextTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/TextTools/src/Resources/views'), 'text-tools');
    }

    public function register() {}
}
