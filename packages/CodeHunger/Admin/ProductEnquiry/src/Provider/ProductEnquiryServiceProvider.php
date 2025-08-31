<?php

namespace CodeHunger\Admin\ProductEnquiry\Provider;

use Illuminate\Support\ServiceProvider;

class ProductEnquiryServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/ProductEnquiry/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/ProductEnquiry/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/ProductEnquiry/src/Resources/views'), 'product-enquiry');
    }

    public function register()
    {
    }
}
