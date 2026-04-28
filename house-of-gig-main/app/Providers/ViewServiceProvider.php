<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\VendorCategory;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('admin.layouts.partials.sidebar', function ($view) {
            $view->with('pages', Page::cms()->get());
            $view->with('modules', Page::module()->get());
        });

        View::composer('front.include.footer', function ($view) {
            $view->with('categories', VendorCategory::all());
        });
    }
}
