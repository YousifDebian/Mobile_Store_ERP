<?php

namespace App\Providers;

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
        \Illuminate\Pagination\Paginator::useTailwind();

        \Illuminate\Support\Facades\Gate::define('manage-products', function ($user) {
            return $user->role === 'inventory_manager';
        });

        \Illuminate\Support\Facades\Gate::define('manage-orders', function ($user) {
            return $user->role === 'sales_manager';
        });

        \Illuminate\Support\Facades\Gate::define('view-dashboard', function ($user) {
            return in_array($user->role, ['inventory_manager', 'sales_manager']);
        });
    }
}
