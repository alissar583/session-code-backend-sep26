
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\CenterController;
use App\Http\Controllers\Web\SpaceController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\DashboardController;

Route::redirect('/', '/login');

// Guest routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Super Admin and Employee
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('centers', CenterController::class);
    Route::resource('spaces', SpaceController::class);

    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

    Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])
        ->name('bookings.confirm');

    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])
        ->name('bookings.reject');
});

// Super Admin only
Route::middleware(['auth', 'super_admin'])->group(function () {

    Route::resource('employees', EmployeeController::class);

});

