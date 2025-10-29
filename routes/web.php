<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

// Public routes (guest only)
Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/', [SesiController::class, 'login'])->name('login.post');
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Home redirect based on role
    Route::get('/home', function () {
        $user = auth()->user();

        switch ($user->role) {
            case 'user':
                return redirect('/admin/user');
            case 'staff':
                return redirect('/admin/staff');
            case 'admin':
                return redirect('/admin/admin');
            default:
                return redirect('/admin');
        }
    })->name('home');

    // Admin routes group
    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/user', [AdminController::class, 'user'])->middleware('userAkses:user');
        Route::get('/staff', [AdminController::class, 'staff'])->middleware('userAkses:staff');
        Route::get('/admin', [AdminController::class, 'admin'])->middleware('userAkses:admin');
    });

    // Logout route
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');
});

// Fallback route
Route::fallback(function () {
    return auth()->check() ? redirect('/admin') : redirect('/');
});
