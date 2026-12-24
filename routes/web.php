<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');

Route::middleware(['auth', 'owner'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('manage/projects', [ProjectController::class, 'index'])->name('manage.projects.index');
    Route::post('manage/projects', [ProjectController::class, 'store'])->name('manage.projects.store');
    Route::put('manage/projects/{project}', [ProjectController::class, 'update'])->name('manage.projects.update');
    Route::delete('manage/projects/{project}', [ProjectController::class, 'destroy'])->name('manage.projects.destroy');
});

require __DIR__.'/settings.php';
