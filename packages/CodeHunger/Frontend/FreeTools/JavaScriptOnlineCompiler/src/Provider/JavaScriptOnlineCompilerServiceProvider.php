<?php

namespace CodeHunger\Frontend\FreeTools\JavaScriptOnlineCompiler\Provider;

use Illuminate\Support\ServiceProvider;

class JavaScriptOnlineCompilerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/JavaScriptOnlineCompiler/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/JavaScriptOnlineCompiler/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/JavaScriptOnlineCompiler/src/Resources/views'), 'javascriptonlinecompiler');
    }

    public function register() {}
}
