<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Pengaturan;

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
        // Kirim $pengaturan ke SEMUA view otomatis (di-cache 60 detik)
        View::composer('*', function ($view) {
            $pengaturan = cache()->remember('pengaturan', 60, fn() => Pengaturan::first());
            $view->with('pengaturan', $pengaturan);
        });
    }
}