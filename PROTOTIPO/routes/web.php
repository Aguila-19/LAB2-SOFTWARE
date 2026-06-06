<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CubicleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Guest Redirection
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register/student', [AuthController::class, 'showRegisterStudent'])->name('register.student');
Route::post('/register/student', [AuthController::class, 'registerStudent']);
Route::get('/register/admin', [AuthController::class, 'showRegisterAdmin'])->name('register.admin');
Route::post('/register/admin', [AuthController::class, 'registerAdmin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Requires Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ReservationController::class, 'dashboard'])->name('dashboard');
    
    // Cubicles List (accessible to all authenticated users)
    Route::get('/cubicles', [CubicleController::class, 'index'])->name('cubicles.index');
    
    // Reservations (List, Store & Cancel)
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/{notification}/respond', [NotificationController::class, 'respond'])->name('notifications.respond');

    // Admin-Only Routes
    Route::middleware(['admin'])->group(function () {
        // Cubicles Administration
        Route::post('/cubicles', [CubicleController::class, 'store'])->name('cubicles.store');
        Route::put('/cubicles/{cubicle}', [CubicleController::class, 'update'])->name('cubicles.update');
        Route::delete('/cubicles/{cubicle}', [CubicleController::class, 'destroy'])->name('cubicles.destroy');
        Route::patch('/cubicles/{cubicle}/status', [CubicleController::class, 'changeStatus'])->name('cubicles.changeStatus');
        
        // Users Administration
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
