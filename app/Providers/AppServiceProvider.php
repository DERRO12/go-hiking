<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Page;
use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cart::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        View::composer(['components.layouts.site', 'components.layouts.admin', 'partials.*'], function ($view) {
            static $shared = null;
            if ($shared === null) {
                $ready = Schema::hasTable('categories');
                $shared = [
                    'navCategories' => $ready ? Category::orderBy('sort')->take(8)->get() : collect(),
                    'footerPages' => $ready ? Page::where('in_footer', true)->get(['title', 'slug']) : collect(),
                ];
            }
            $view->with($shared + ['cartCount' => app(Cart::class)->count()]);
        });
    }
}
