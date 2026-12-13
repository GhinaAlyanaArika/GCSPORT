<?php

namespace App\Providers;

use App\Helpers\Gcs;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai tampilan Bootstrap 5 (sesuai Pertemuan 6)
        Paginator::useBootstrapFive();

        // Data kontak tersedia di semua view
        View::share('kontak', (object) Gcs::KONTAK);
    }
}
