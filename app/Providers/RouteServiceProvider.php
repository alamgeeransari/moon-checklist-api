<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->group(function () {
                    Route::prefix('v1')
                        ->name('api.v1.')
                        ->group(base_path('routes/api/v1.php'));
                });
        });
    }
}
