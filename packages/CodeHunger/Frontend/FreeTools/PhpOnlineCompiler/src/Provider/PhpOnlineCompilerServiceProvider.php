<?php

namespace CodeHunger\Frontend\FreeTools\PhpOnlineCompiler\Provider;

use Illuminate\Support\ServiceProvider;

class PhpOnlineCompilerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PhpOnlineCompiler/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PhpOnlineCompiler/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/PhpOnlineCompiler/src/Resources/views'), 'phponlinecompiler');
    }

    public function register() {}
}
