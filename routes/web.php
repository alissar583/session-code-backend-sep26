<?php

use App\Http\Controllers\ProfileController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('users', function () {
    $users = User::query()->paginate(10);
    return view('users.index', compact('users'));
})->name('users.index');



Route::get("switch/{lang}", function ($lang) {
    session(['locale' => $lang]);
    return redirect()->back();
})->name("lang");

require __DIR__ . '/auth.php';
