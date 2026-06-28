<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Set locale Carbon ke Indonesia agar nama bulan tampil dalam Bahasa Indonesia
        Carbon::setLocale('id');

        // Force HTTPS di production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
