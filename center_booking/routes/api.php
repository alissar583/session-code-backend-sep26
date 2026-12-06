
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CenterController;
use App\Http\Controllers\Api\SpaceController;
use App\Http\Controllers\Api\BookingController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Customer-only routes
Route::middleware(['auth:sanctum', 'customer'])->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // Centers
    Route::get('/centers', [CenterController::class, 'index']);

    Route::get('/centers/{center}', [CenterController::class, 'show'])
        ->whereNumber('center');

    // Spaces
    Route::get('/centers/{center}/spaces', [SpaceController::class, 'index'])
        ->whereNumber('center');

    Route::get('/spaces/available', [BookingController::class, 'availableSpaces']);

    Route::get('/spaces/{space}', [SpaceController::class, 'show'])
        ->whereNumber('space');

    // Bookings
    Route::post('/bookings', [BookingController::class, 'store']);

    Route::get('/bookings', [BookingController::class, 'index']);

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->whereNumber('booking');

    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->whereNumber('booking');

});
