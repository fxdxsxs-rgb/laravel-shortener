<?php

require __DIR__.'/auth.php';
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return to_route('links.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/links', [LinkController::class, 'index'])
        ->name('links.index');
    Route::post('/links', [LinkController::class, 'store'])
        ->name('links.store');
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])
        ->name('links.destroy');
    Route::get('/links/{link}/statistics', [StatisticsController::class, 'show'])
        ->name('links.statistics');
});

Route::get('/docs', [\App\Http\Controllers\ApiDocsController::class, 'ui'])->name('docs');
Route::get('/openapi.json', [\App\Http\Controllers\ApiDocsController::class, 'spec'])->name('openapi');
Route::get('/{shortCode}', RedirectController::class)
    ->whereAlphaNumeric('shortCode')
    ->name('links.redirect');

