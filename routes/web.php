<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\LinkController;
use App\Http\Controllers\Admin\SongController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Avalik pool (täiendatakse 4. etapis)
Route::view('/', 'home')->name('home');

// Sisselogimine; registreerimine, parooli lähtestamine ja e-posti kinnitamine on välja lülitatud
Auth::routes([
    'register' => false,
    'reset' => false,
    'confirm' => false,
    'verify' => false,
]);

// Administreerimisliides
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');

    Route::resource('documents', DocumentController::class)->except('show');
    Route::post('documents/{document}/move/{direction}', [DocumentController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('documents.move');

    Route::resource('songs', SongController::class)->except('show');

    // Viited: lisamine dokumendile või muusikapalale (morph map'i nimi), muutmine, kustutamine, järjestus
    Route::post('{linkableType}/{linkableId}/links', [LinkController::class, 'store'])
        ->whereIn('linkableType', ['document', 'song'])
        ->whereNumber('linkableId')
        ->name('links.store');
    Route::put('links/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::delete('links/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
    Route::post('links/{link}/move/{direction}', [LinkController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('links.move');
});
