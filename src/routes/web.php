<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\PayloadController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AttemptController::class, 'dashboard'])->name('dashboard');

    // Admin
    Route::middleware('requireRole:admin')->group(function () {
        Route::resource('modules', ModuleController::class);
        Route::resource('cases', CaseStudyController::class);
    });

    // User
    Route::get('/lab', [LabController::class, 'index'])->name('lab.index');
    Route::get('/lab/cases/{caseStudy}', [LabController::class, 'show'])->name('lab.show');
    Route::post('/lab/cases/{caseStudy}/submit', [AttemptController::class, 'submit'])->name('lab.submit');

    Route::get('/payloads', [PayloadController::class, 'index'])->name('payloads.index');
    Route::get('/payloads/create', [PayloadController::class, 'create'])->name('payloads.create');
    Route::post('/payloads', [PayloadController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('payloads.store');
    Route::get('/payloads/{evidenceId}', [PayloadController::class, 'show'])->name('payloads.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
