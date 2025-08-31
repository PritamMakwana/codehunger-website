<?php

namespace CodeHunger\Admin\Product\Provider;

use Illuminate\Support\ServiceProvider;

class ProductServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Product/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Product/src/Resources/views'), 'product');
    }

    public function register()
    {
    }
}
