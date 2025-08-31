<?php

namespace CodeHunger\Frontend\FreeTools\RobotsTxt\Provider;

use Illuminate\Support\ServiceProvider;

class RobotsTxtServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/RobotsTxt/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/RobotsTxt/src/Resources/views'), 'robots-txt');
    }
    public function register() {}
}
