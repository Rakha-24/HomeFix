<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceAreaController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');

Route::get('/service-areas', [ServiceAreaController::class, 'index'])->name('service-areas');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');

Route::get('/request-service', [ServiceRequestController::class, 'create'])->name('service-request.create');
Route::post('/request-service', [ServiceRequestController::class, 'store'])->middleware('throttle:5,10')->name('service-request.store');

Route::get('/thank-you', [PageController::class, 'thankYou'])->name('thank-you');

// TEMP: one-time DB provisioning (remove after Neon is seeded)
Route::get('/__setup/{token}', function (string $token) {
    if (! env('SETUP_TOKEN') || ! hash_equals((string) env('SETUP_TOKEN'), $token)) {
        abort(403);
    }

    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);

    return '<pre>'.e(\Illuminate\Support\Facades\Artisan::output()).'</pre>';
})->withoutMiddleware(\Illuminate\Session\Middleware\StartSession::class)->where('token', '[A-Za-z0-9]+');
