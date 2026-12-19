<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Portfolio page (TR/EN)
Route::get('/', [PortfolioController::class, 'home'])->name('home');

// JSON endpoints used by the assistant and for checks
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/ask', [PortfolioController::class, 'ask'])->name('ask');
    Route::get('/health', [PortfolioController::class, 'health'])->name('health');
});
