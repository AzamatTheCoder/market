<?php

namespace App\Providers;

use App\Models\Categore;
use App\Models\Carousel; // ✅ MUHIM QATOR
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // BARCHA VIEW'LAR UCHUN CATEGORY
        View::composer('*', function ($view) {
            $view->with('categories', Categore::all());
        });

        // FAQAT HEADER UCHUN CAROUSEL
        View::composer('layouts.header', function ($view) {
            $view->with(
                'carousels',
                Carousel::where('status', 1)
                    ->orderBy('id', 'desc')
                    ->get()
            );
        });
    }
}
