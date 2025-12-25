<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // ← Add this
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Make $menuCategories available to all frontend views
        View::composer('front.*', function ($view) {
            $menuCategories = Category::where('is_active', 1)
                ->whereNull('parent_id')
                ->with('children')
                ->get();
            $view->with('menuCategories', $menuCategories);
        });
    }
}
