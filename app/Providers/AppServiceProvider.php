<?php

namespace App\Providers;

use App\Services\AdService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use CodeHunger\Admin\Roles\Models\Role;
use Illuminate\Support\ServiceProvider;
use CodeHunger\Admin\Roles\Models\RolePermission;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(AdService::class, function ($app) {
            return new AdService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        Blade::if('haveaccess', function ($route) {
            $roleId = Auth::guard('admin')->user()->role_id;
            $userSlug = Role::whereIn('slug', ['admin'])->first();

            if ($userSlug->id == $roleId) {
                return true;
            }
            if (is_array($route)) {
                $flag = false;
                foreach ($route as $singleRoute) {
                    $roleId = Auth::guard('admin')->user()->role_id;
                    if (
                        RolePermission::where([
                            'role_id' => $roleId,
                            'route_name' => $singleRoute,
                        ])->first()
                    ) {
                        $flag = true;
                    }
                    if ($flag) {
                        break;
                    }
                }
                return $flag;
            } else {
                $roleId = Auth::guard('admin')->user()->role_id;
                if (
                    RolePermission::where([
                        'role_id' => $roleId,
                        'route_name' => $route,
                    ])->first()
                ) {
                    return true;
                }
            }
        });

        Paginator::useBootstrap();
    }
}
