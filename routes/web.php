<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (data menu kini dari database; jam buka & kontak di config/studio.php)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/cerita', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area customer: keranjang dan riwayat pesanan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->whereNumber('product')->name('cart.add');
    Route::patch('/keranjang/{product}', [CartController::class, 'update'])->whereNumber('product')->name('cart.update');
    Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->whereNumber('product')->name('cart.remove');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
});

/*
|--------------------------------------------------------------------------
| Panel admin (hanya role admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('kategori', Admin\CategoryController::class)
        ->parameters(['kategori' => 'category'])->names('categories')->except(['show', 'create']);

    Route::resource('produk', Admin\ProductController::class)
        ->parameters(['produk' => 'product'])->names('products')->except(['show']);

    Route::get('/laporan', Admin\ReportController::class)->name('reports');

    Route::resource('akun', Admin\UserController::class)
        ->parameters(['akun' => 'user'])->names('users')->except(['show']);
});
