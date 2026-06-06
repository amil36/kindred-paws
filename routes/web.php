<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AnimalController as AdminAnimalController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

// Animal Catalog
Route::get('/katalog', [AnimalController::class, 'index'])->name('animals.index');
Route::get('/katalog/{slug}', [AnimalController::class, 'show'])->name('animals.show');

// Adoption
Route::get('/adopsi/{slug}', [AdoptionController::class, 'create'])->name('adoption.create');
Route::post('/adopsi/{slug}', [AdoptionController::class, 'store'])->name('adoption.store');
Route::get('/adopsi/sukses/{application}', [AdoptionController::class, 'success'])->name('adoption.success');

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze / Jetstream style stubs)
|--------------------------------------------------------------------------
*/

// Auth Routes (hanya login untuk admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Animals CRUD
        Route::resource('animals', AdminAnimalController::class);
        Route::post('animals/{id}/restore', [AdminAnimalController::class, 'restore'])->name('animals.restore');

        // Adoption Applications
        Route::resource('applications', ApplicationController::class)->only(['index', 'show']);
        Route::post('applications/{application}/approve', [ApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('applications/{application}/reject', [ApplicationController::class, 'reject'])->name('applications.reject');
        Route::post('applications/{application}/reviewing', [ApplicationController::class, 'setReviewing'])->name('applications.reviewing');

        // Settings
        Route::get('pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::post('pengaturan', [SettingController::class, 'update'])->name('settings.update');
        Route::post('pengaturan/profil', [SettingController::class, 'updateProfile'])->name('settings.profile');
    });
