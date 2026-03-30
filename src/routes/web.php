<?php

use App\Http\Controllers\DomainController;
use App\Http\Controllers\DomainCheckController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/domains', [DomainController::class, 'list'])->name('domains.list');
    Route::post('/domains', [DomainController::class, 'store'])->name('domains.store');
    Route::put('/domains/{domain}', [DomainController::class, 'update'])->name('domains.update');
    Route::delete('/domains/{domain}', [DomainController::class, 'destroy'])->name('domains.destroy');

    Route::get('/users', [DomainController::class, 'users'])->name('users.list');

    Route::get('/domain-check', [DomainCheckController::class, 'list'])->name('domain-check.list');
    Route::post('/domain-check', [DomainCheckController::class, 'store'])->name('domain-check.store');
    Route::put('/domain-check/{domain}', [DomainCheckController::class, 'update'])->name('domain-check.update');
    Route::delete('/domain-check/{domain}', [DomainCheckController::class, 'destroy'])->name('domain-check.destroy');

    Route::get('/logs', [LogController::class, 'list'])->name('log.list');
});

require __DIR__.'/auth.php';
