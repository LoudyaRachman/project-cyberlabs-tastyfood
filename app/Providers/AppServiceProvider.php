<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pesan;
use App\Models\Kontak; // tambahkan ini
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
        // Total pesan masuk (unread)
        View::composer('*', function ($view) {
            $view->with('sidebarTotalPesan', Pesan::where('status', 'unread')->count());
        });

        // Total sampah (trash)
        View::composer('*', function ($view) {
            $view->with([
                'trashBerita' => Berita::onlyTrashed()->count(),
                'trashGaleri' => Galeri::onlyTrashed()->count(),
                'trashPesan'  => Pesan::onlyTrashed()->count(),
            ]);
        });

        // Data kontak untuk semua halaman
        View::composer('*', function ($view) {
            $view->with('kontak', Kontak::first());
        });
    }
}
