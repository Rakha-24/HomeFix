<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        then: function (): void {
            // TEMP: one-time DB provisioning for Neon (remove after seeding)
            Route::get('/__setup/{token}', function (string $token) {
                if (! env('SETUP_TOKEN') || ! hash_equals((string) env('SETUP_TOKEN'), $token)) {
                    abort(403);
                }

                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);

                return '<pre>'.e(\Illuminate\Support\Facades\Artisan::output()).'</pre>';
            })->where('token', '[A-Za-z0-9]+');
        },
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
