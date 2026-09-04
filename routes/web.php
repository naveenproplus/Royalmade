<?php

use App\Http\Controllers\ActionLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('unauthorized', function () {
    return view('unauthorized');
})->name('unauthorized');

Route::get('login', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('dashboard');
    }

    return view('auth.login');
})->name('login');

Route::get('forget-password', function () {
    return view('auth.login');
})->name('forget-password');

Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('refresh-csrf-token', [AuthController::class, 'refreshCsrfToken'])->name('refresh-csrf');

Route::middleware(['office'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/backups/download', [BackupController::class, 'download'])
        ->middleware('permission:View Backups')
        ->name('backup.download');

    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'index')->name('profile.index');
        Route::get('/edit', 'edit')->name('profile.edit');
        Route::put('/', 'update')->name('profile.update');
        Route::put('/password', 'updatePassword')->name('profile.password');
    });

    Route::resource('roles', RoleController::class);
    Route::post('roles/{id}/restore', [RoleController::class, 'restore'])->name('roles.restore');

    Route::resource('users', UserController::class);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

    Route::controller(SettingController::class)->prefix('settings')->group(function () {
        Route::get('/', 'index')->name('settings.index');
        Route::put('/', 'update')->name('settings.update');
    });

    Route::controller(ActionLogController::class)->prefix('action-logs')->group(function () {
        Route::get('/', 'index')->name('action-logs.index');
        Route::get('{id}', 'show')->name('action-logs.show');
    });
});

Route::get('/getStates', [GeneralController::class, 'getStates'])->name('getStates');
Route::get('/getDistricts', [GeneralController::class, 'getDistricts'])->name('getDistricts');
Route::get('/getCities', [GeneralController::class, 'getCities'])->name('getCities');
Route::get('/getPinCodes', [GeneralController::class, 'getPinCodes'])->name('getPinCodes');

Route::any('admin/{path?}', function (?string $path = null) {
    return redirect('/'.ltrim((string) $path, '/'), 301);
})->where('path', '.*');
