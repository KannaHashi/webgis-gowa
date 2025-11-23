<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard route
Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Dashboard API routes
Route::middleware(['auth'])->group(function () {
    Route::get('api/dashboard/stats', [App\Http\Controllers\DashboardController::class, 'getStats'])
        ->name('dashboard.stats');
});

// Map routes
Route::middleware(['auth'])->group(function () {
    Route::get('map', [App\Http\Controllers\MapController::class, 'index'])->name('map');
    Route::get('api/map/layer/{id}', [App\Http\Controllers\MapController::class, 'getLayerData'])->name('map.layer');
    Route::get('api/map/year/{year}', [App\Http\Controllers\MapController::class, 'getYearLayers'])->name('map.year');
    Route::get('api/map/years', [App\Http\Controllers\MapController::class, 'getAvailableYears'])->name('map.years');
    Route::get('api/map/stats/{year}', [App\Http\Controllers\MapController::class, 'getYearStats'])->name('map.stats');
});

// Tutupan Lahan routes (admin only for create, edit, delete)
Route::middleware(['auth'])->group(function () {
    Route::get('tutupan-lahan', [App\Http\Controllers\TutupanLahanController::class, 'index'])->name('tutupan-lahan.index');
    Route::get('tutupan-lahan/{tutupanLahan}', [App\Http\Controllers\TutupanLahanController::class, 'show'])->name('tutupan-lahan.show');

    // Admin only routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('tutupan-lahan/create', [App\Http\Controllers\TutupanLahanController::class, 'create'])->name('tutupan-lahan.create');
        Route::post('tutupan-lahan', [App\Http\Controllers\TutupanLahanController::class, 'store'])->name('tutupan-lahan.store');
        Route::get('tutupan-lahan/{tutupanLahan}/edit', [App\Http\Controllers\TutupanLahanController::class, 'edit'])->name('tutupan-lahan.edit');
        Route::put('tutupan-lahan/{tutupanLahan}', [App\Http\Controllers\TutupanLahanController::class, 'update'])->name('tutupan-lahan.update');
        Route::delete('tutupan-lahan/{tutupanLahan}', [App\Http\Controllers\TutupanLahanController::class, 'destroy'])->name('tutupan-lahan.destroy');
    });
});

// Data BPS routes (admin only for create, edit, delete)
Route::middleware(['auth'])->group(function () {
    Route::get('data-bps', [App\Http\Controllers\DataBpsController::class, 'index'])->name('data-bps.index');
    Route::get('data-bps/{dataBps}', [App\Http\Controllers\DataBpsController::class, 'show'])->name('data-bps.show');
    Route::get('api/data-bps/year/{year}', [App\Http\Controllers\DataBpsController::class, 'getByYear'])->name('data-bps.year');
    Route::get('api/data-bps/years', [App\Http\Controllers\DataBpsController::class, 'getAvailableYears'])->name('data-bps.years');

    // Admin only routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('data-bps/create', [App\Http\Controllers\DataBpsController::class, 'create'])->name('data-bps.create');
        Route::post('data-bps', [App\Http\Controllers\DataBpsController::class, 'store'])->name('data-bps.store');
        Route::get('data-bps/{dataBps}/edit', [App\Http\Controllers\DataBpsController::class, 'edit'])->name('data-bps.edit');
        Route::put('data-bps/{dataBps}', [App\Http\Controllers\DataBpsController::class, 'update'])->name('data-bps.update');
        Route::delete('data-bps/{dataBps}', [App\Http\Controllers\DataBpsController::class, 'destroy'])->name('data-bps.destroy');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
