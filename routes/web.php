<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;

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

Route::get('/', [HomeController::class, 'index'])->name('home');

// Product listing by category
Route::get('/category/{slug}', [FrontProductController::class, 'category'])->name('products.category');

// All products listing
Route::get('/products', [FrontProductController::class, 'index'])->name('products.index');

// Product detail
Route::get('/products/{slug}', [FrontProductController::class, 'show'])->name('products.show');

require __DIR__.'/auth.php';
