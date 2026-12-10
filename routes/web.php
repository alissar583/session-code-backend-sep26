<?php

use App\Http\Controllers\ProfileController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth:customer', 'verified'])->name('dashboard');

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


Route::get('products', function () {
    $products = Product::with('media')->get();
    return view('products.index', compact('products'));
})->name('products.index');
require __DIR__ . '/auth.php';


Route::get('products/create', function () {
    return view('products.create');
})->name('products.create');

Route::post('products', function (Request $request) {
    // $product = Product::find(62);
    $product = Product::create([
        'name' => $request->name,
        'user_id' => User::create([
            'name' => time() . "afs",
            'password' => "afs",
            'email' => "afs",
        ])->id
    ]);

    $product->addMediaFromRequest('image')->toMediaCollection('images');
    return redirect()->route('products.index');
    // return Product::find(62)->getMedia('images');/

    // $products = Product::with('media')->get();
    // return ProductResource::collection($products);
})->name('products.store');
