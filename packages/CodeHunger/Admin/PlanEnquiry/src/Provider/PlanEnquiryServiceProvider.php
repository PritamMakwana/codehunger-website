<?php

namespace CodeHunger\Admin\PlanEnquiry\Provider;

use Illuminate\Support\ServiceProvider;

class PlanEnquiryServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/PlanEnquiry/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/PlanEnquiry/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/PlanEnquiry/src/Resources/views'), 'plan-enquiry');
    }

    public function register()
    {
    }
}
