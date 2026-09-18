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

                ini_set('max_execution_time', 900);
                ini_set('memory_limit', '512M');

                \Illuminate\Support\Facades\DB::purge('pgsql');
                \Illuminate\Support\Facades\DB::reconnect('pgsql');

                $out = '';

                try {
                    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                    $out .= \Illuminate\Support\Facades\Artisan::output();
                } catch (Throwable $e) {
                    $out .= 'MIGRATE FAILED: '.$e::class.': '.$e->getMessage().PHP_EOL;
                }

                if (\App\Models\Service::count() === 0 && \App\Models\Project::count() === 0) {
                    try {
                        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
                        $out .= \Illuminate\Support\Facades\Artisan::output();
                    } catch (Throwable $e) {
                        $out .= 'SEED FAILED: '.$e::class.': '.$e->getMessage().PHP_EOL;
                    }
                } else {
                    $out .= 'SKIP seed (data already present)'.PHP_EOL;
                }

                return '<pre>'.e($out).'</pre>';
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
