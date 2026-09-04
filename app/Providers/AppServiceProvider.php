<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\AliasLoader;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
    $this->app->register(\Intervention\Image\ImageServiceProvider::class);
    
    $loader = \Illuminate\Foundation\AliasLoader::getInstance();
    $loader->alias('Image', \Intervention\Image\Facades\Image::class);
    }

    public function boot()
    {
        Route::redirect('/home', '/admin/dashboard');
    }
}