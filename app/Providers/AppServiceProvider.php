<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Set locale Carbon ke Bahasa Indonesia (agar isoFormat & translatedFormat tampil dalam BI)
        Carbon::setLocale('id');

        // Gunakan Bootstrap pagination agar tampil konsisten dengan Bootstrap 5
        Paginator::useBootstrap();
    }
}
