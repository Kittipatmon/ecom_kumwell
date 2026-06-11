<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Dynamically detect Cloudflare Tunnel requests
        $host = request()->getHost();
        if (str_ends_with($host, '.trycloudflare.com')) {
            config(['app.url' => 'https://' . $host]);
            \Illuminate\Support\Facades\URL::forceScheme('https');
            \Illuminate\Support\Facades\Vite::useHotFile(storage_path('vite.hot'));
        } elseif (str_starts_with(config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}

