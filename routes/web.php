<?php

use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SyauqiPro — web routes (single user)
|--------------------------------------------------------------------------
| Internal JSON endpoints live under /api but stay on the `web` middleware
| group so they share session auth + CSRF (Alpine sends the X-CSRF-TOKEN).
*/

// ---- Auth ----------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

// ---- App (authenticated) -------------------------------------------------
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Internal JSON API (Alpine)
    Route::prefix('api')->group(function () {
        Route::post('/tasks', [TaskApiController::class, 'store'])->name('api.tasks.store');
        Route::patch('/tasks/{task}/complete', [TaskApiController::class, 'complete'])->name('api.tasks.complete');
        Route::patch('/tasks/{task}/snooze', [TaskApiController::class, 'snooze'])->name('api.tasks.snooze');
    });
});
