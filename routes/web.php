<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('admin.projects.store');
    Route::delete('/projects/{project}', [AdminController::class, 'destroyProject'])->name('admin.projects.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/skills', [\App\Http\Controllers\SkillController::class, 'index'])->name('admin.skills');
    Route::post('/skills', [\App\Http\Controllers\SkillController::class, 'store'])->name('admin.skills.store');
    Route::put('/skills/{skill}', [\App\Http\Controllers\SkillController::class, 'update'])->name('admin.skills.update');
    Route::delete('/skills/{skill}', [\App\Http\Controllers\SkillController::class, 'destroy'])->name('admin.skills.destroy');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/kelola-project', [\App\Http\Controllers\ProjectManageController::class, 'index'])->name('kelola.index');
    Route::post('/kelola-project', [\App\Http\Controllers\ProjectManageController::class, 'store'])->name('kelola.store');
    Route::put('/kelola-project/{project}', [\App\Http\Controllers\ProjectManageController::class, 'update'])->name('kelola.update');
    Route::delete('/kelola-project/{project}', [\App\Http\Controllers\ProjectManageController::class, 'destroy'])->name('kelola.destroy');
});