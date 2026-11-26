<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- MUY IMPORTANTE QUE ESTÉ ESTA LÍNEA

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Esto obliga a Laravel a generar TODOS los assets con HTTPS si estamos en Railway
        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }
    }
}