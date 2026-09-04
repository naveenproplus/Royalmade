<?php

use App\Http\Controllers\Admin\ActionLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\GeneralController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// User login (placeholder until user frontend is implemented)
Route::get('login', function () {
    if (Auth::check() && Auth::user()->user_type === 'user') {
        return redirect('/');
    }

    if (view()->exists('user.auth.login')) {
        return view('user.auth.login');
    }

    return response('User login page is not implemented yet.', 501);
})->name('user.login');

// Admin unauthorized page
Route::get('admin/unauthorized', function () {
    return view('admin.unauthorized');
})->name('admin.unauthorized');

// Admin Auth and Dashboard routes
Route::get('admin', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

Route::get('admin/login', function () {
    if (Auth::check() && Auth::user()->user_type === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.auth.login');
})->name('admin.login');

Route::get('admin/forget-password', function () {
    return view('admin.auth.login');
})->name('admin.forget-password');

Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('admin/refresh-csrf-token', [AdminAuthController::class, 'refreshCsrfToken'])->name('admin.refresh-csrf');

// Admin Routes (Protected by admin middleware)
Route::prefix('admin')->middleware(['admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Backup download
    Route::post('/backups/download', [BackupController::class, 'download'])
        ->middleware('permission:View Backups')
        ->name('admin.backup.download');

    // Profile
    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'index')->name('admin.profile.index');
        Route::get('/edit', 'edit')->name('admin.profile.edit');
        Route::put('/', 'update')->name('admin.profile.update');
        Route::put('/password', 'updatePassword')->name('admin.profile.password');
    });

    // Roles & Permissions
    Route::resource('roles', RoleController::class, ['as' => 'admin']);
    Route::post('roles/{id}/restore', [RoleController::class, 'restore'])->name('admin.roles.restore');

    // Admin Users
    Route::resource('users', UserController::class, ['as' => 'admin']);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('admin.users.restore');

    // Settings
    Route::controller(SettingController::class)->prefix('settings')->group(function () {
        Route::get('/', 'index')->name('admin.settings.index');
        Route::put('/', 'update')->name('admin.settings.update');
    });

    // Action Logs
    Route::controller(ActionLogController::class)->prefix('action-logs')->group(function () {
        Route::get('/', 'index')->name('admin.action-logs.index');
        Route::get('{id}', 'show')->name('admin.action-logs.show');
    });
});

Route::get('/getStates', [GeneralController::class, 'getStates'])->name('getStates');
Route::get('/getDistricts', [GeneralController::class, 'getDistricts'])->name('getDistricts');
Route::get('/getCities', [GeneralController::class, 'getCities'])->name('getCities');
Route::get('/getPinCodes', [GeneralController::class, 'getPinCodes'])->name('getPinCodes');

