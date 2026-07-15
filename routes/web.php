<?php

use App\Http\Controllers\PersonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PersonController::class, 'home']);

Route::get('/home', [PersonController::class, 'home'])->name('home');

Route::get('/form', [PersonController::class, 'form'])->name('form');

Route::get('/persons/{person}', [PersonController::class, 'show'])->name('persons.show');

Route::get('/persons/{person}/edit', [PersonController::class, 'edit'])->name('persons.edit');

Route::delete('/persons/{person}', [PersonController::class, 'destroy'])->name('persons.destroy');

// Store route
Route::post('/person-store', [PersonController::class, 'store'])->name('persons.store');

Route::put('/persons/{person}', [PersonController::class, 'update'])->name('persons.update');

// Fallback custom storage route to serve files directly on Windows/permission limited environments
Route::get('/app-storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*')->name('app-storage');
