<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Artist\ItemController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MerchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AuthController;

Route::get('/', fn() => view('welcome'));
Route::get('/about', fn() => view('about'));
Route::get('/artist', fn() => view('artist'));
Route::get('/uslugi', fn() => view('uslugi'));
Route::get('/corzine', fn() => view('corzone'));

Route::get('/merch', [MerchController::class, 'index'])->name('merch.index');

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/dashboard-artist', fn() => view('dashboard-artist'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard-artist');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
    
Route::get('/services', [ServiceController::class, 'index'])
    ->name('services.index');

Route::get('/services/{service}', [ServiceController::class, 'show'])
    ->name('services.show');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::post('/products', [ProductController::class, 'store'])->name('product.store');
Route::post('/services', [ServiceController::class, 'store'])->name('service.store');
    Route::get('/artist/items', [ItemController::class, 'index'])->name('artist.items');
    Route::post('/artist/products', [ProductController::class, 'store'])->name('artist.products.store');
    Route::post('/artist/services', [ServiceController::class, 'store'])->name('artist.services.store');
Route::post('/cart/service/add/{service}', 
        [CartController::class, 'addService']
    )->name('cart.service.add');
        Route::post('/favorite/service/{service}', [FavoriteController::class, 'toggleService'])
        ->name('favorite.service.toggle');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/increase/{cartItem}', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/cart/decrease/{cartItem}', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');

    Route::post('/product/{product}/toggle', [ProductController::class, 'toggle'])->name('product.toggle');
    Route::post('/service/{service}/toggle', [ServiceController::class, 'toggle'])
        ->name('service.toggle');
});


Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');

require __DIR__ . '/auth.php';