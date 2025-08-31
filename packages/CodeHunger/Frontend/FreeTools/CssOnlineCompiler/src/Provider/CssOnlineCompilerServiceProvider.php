<?php

namespace CodeHunger\Frontend\FreeTools\CssOnlineCompiler\Provider;

use Illuminate\Support\ServiceProvider;

class CssOnlineCompilerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/CssOnlineCompiler/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/CssOnlineCompiler/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/CssOnlineCompiler/src/Resources/views'), 'cssonlinecompiler');
    }

    public function register() {}
}
