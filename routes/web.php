<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VariableScopeController;

use Inertia\Inertia;

Route::get('/local-variable', [
    VariableScopeController::class,
    'localVariable']);

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
