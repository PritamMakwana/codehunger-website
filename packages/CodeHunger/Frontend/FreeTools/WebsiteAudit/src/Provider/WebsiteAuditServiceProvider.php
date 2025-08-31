<?php

namespace CodeHunger\Frontend\FreeTools\WebsiteAudit\Provider;

use Illuminate\Support\ServiceProvider;

class WebsiteAuditServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WebsiteAudit/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WebsiteAudit/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/WebsiteAudit/src/Resources/views'), 'website-audit-tools');
    }

    public function register() {}
}
