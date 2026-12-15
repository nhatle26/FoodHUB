<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        Paginator::defaultView('vendor.pagination.lucian');

        View::composer('layouts.admin', function ($view): void {
            if (! array_key_exists('pendingShopCount', $view->getData())) {
                $pendingShopCount = Schema::hasTable('shops')
                    ? DB::table('shops')->where('status', 'pending')->count()
                    : 0;
                $view->with('pendingShopCount', $pendingShopCount);
            }
        });
    }
}
