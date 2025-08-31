<?php

namespace CodeHunger\Frontend\FreeTools\YoutubeVideoSeo\Provider;

use Illuminate\Support\ServiceProvider;

class YoutubeVideoSeoServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/YoutubeVideoSeo/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Frontend/FreeTools/YoutubeVideoSeo/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Frontend/FreeTools/YoutubeVideoSeo/src/Resources/views'), 'youtubevideoseo');
    }

    public function register() {}
}
