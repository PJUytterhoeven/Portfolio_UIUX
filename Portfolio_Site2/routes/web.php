<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Nederlands is de standaard en staat op /.
Route::middleware('locale:nl')->name('nl.')->group(function () {
    Route::get('/', [PortfolioController::class, 'home'])->name('home');
    Route::get('/projecten/{slug}', [PortfolioController::class, 'project'])->name('project');
});

// Engels staat op /en/, met dezelfde structuur.
Route::prefix('en')->middleware('locale:en')->name('en.')->group(function () {
    Route::get('/', [PortfolioController::class, 'home'])->name('home');
    Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('project');
});
