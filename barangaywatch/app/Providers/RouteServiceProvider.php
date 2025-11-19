<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

class RouteServiceProvider extends ServiceProvider
{
    // After login/registration, users go here first
    public const HOME = '/redirect-by-role';

    public function boot(): void
    {
        // OPTION 2: register custom route middleware alias here
        Route::aliasMiddleware('role', RoleMiddleware::class);
    }
}
