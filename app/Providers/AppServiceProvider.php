<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Tambahkan ini
use App\Models\OrderActivity;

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
        //// Berbagi data ke semua view
        View::composer('*', function ($view) {
            $notifications = OrderActivity::latest()->take(5)->get();
            $unreadCount = OrderActivity::count(); // Kamu bisa ganti dengan count data yang belum dibaca saja

            $view->with([
                'notifications' => $notifications,
                'unreadCount' => $unreadCount
            ]);
        });
    }
}
