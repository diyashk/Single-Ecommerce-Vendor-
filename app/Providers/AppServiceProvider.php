<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        require_once app_path('helpers.php');

        View::composer('*', function ($view) {
            $view->with('productImages', [
                'headphones' => 'images/products/headphones.svg',
                'smartphones' => 'images/products/smartphone.svg',
                'phone' => 'images/products/smartphone.svg',
                'laptops' => 'images/products/laptop.svg',
                'laptop' => 'images/products/laptop.svg',
                'tablets' => 'images/products/tablet.svg',
                'tablet' => 'images/products/tablet.svg',
                'audio' => 'images/products/headphones.svg',
                'gaming' => 'images/products/gaming-mouse.svg',
                'smartwatches' => 'images/products/smartwatch.svg',
                'smartwatch' => 'images/products/smartwatch.svg',
                'cameras' => 'images/products/camera.svg',
                'camera' => 'images/products/camera.svg',
                'accessories' => 'images/products/keyboard.svg',
                'keyboard' => 'images/products/keyboard.svg',
            ]);

            $view->with('productImagesByIndex', [
                asset('images/products/headphones.svg'),
                asset('images/products/smartphone.svg'),
                asset('images/products/laptop.svg'),
                asset('images/products/smartwatch.svg'),
                asset('images/products/tablet.svg'),
            ]);
        });
    }
}
