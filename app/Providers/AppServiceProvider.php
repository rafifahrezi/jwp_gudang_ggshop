<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use App\Models\Barang;
use Illuminate\Support\Facades\View;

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
        Event::listen(Login::class, function ($event) {

            $event->user->update([
                'last_login_at' => now()
            ]);
        });

        View::composer('*', function ($view) {

            $lowStockCount = Barang::lowStock()->count();

            $view->with('lowStockCount', $lowStockCount);
        });
    }
}
