<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

use Throwable;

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

                $out = '';
                $probe = '';

                try {
                    \Illuminate\Support\Facades\DB::enableQueryLog();

                    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                } catch (Throwable $e) {
                    $probe = 'POOLED TRY FAILED: '.$e::class.': '.$e->getMessage().PHP_EOL;
                    $probe .= 'attempt1 last queries: '.json_encode(array_slice(\Illuminate\Support\Facades\DB::getQueryLog(), -6)).PHP_EOL;

                    try {
                        $t = \Illuminate\Support\Facades\DB::select("select to_regclass('sessions') as t, to_regclass('migrations') as m");
                        $probe .= 'to_regclass: '.json_encode($t).PHP_EOL;
                    } catch (Throwable $e2) {
                        $probe .= 'probe query failed: '.$e2->getMessage().PHP_EOL;
                    }

                    $cfg = \Illuminate\Support\Facades\DB::connection('pgsql')->getConfig();
                    $cfg['host'] = 'ep-silent-block-az1sd9tv.c-3.ap-southeast-1.aws.neon.tech';
                    $cfg['url'] = null;
                    config(['database.connections.pgsql' => $cfg + ['sslmode' => 'require']]);
                    \Illuminate\Support\Facades\DB::purge('pgsql');
                    \Illuminate\Support\Facades\DB::reconnect('pgsql');
                    \Illuminate\Support\Facades\DB::enableQueryLog();

                    try {
                        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                    } catch (Throwable $e3) {
                        throw new RuntimeException($probe.'NONPOOLED TRY FAILED: '.$e3->getMessage());
                    }
                }

                if (\App\Models\Service::count() === 0 && \App\Models\Project::count() === 0) {
                    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
                }

                return '<pre>OK'.PHP_EOL.$probe.e(\Illuminate\Support\Facades\Artisan::output()).'</pre>';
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
