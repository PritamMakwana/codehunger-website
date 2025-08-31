<?php

namespace CodeHunger\Frontend\FreeTools\WritingTools\Provider;

use Illuminate\Support\ServiceProvider;

class WritingToolsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WritingTools/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WritingTools/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WritingTools/src/Resources/views'), 'writing-tools');
    }

    public function register() {}
}
