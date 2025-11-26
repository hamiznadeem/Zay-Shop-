<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;


Route::get('/', [ViewController::class, 'view_home'])->name('home');

Route::get('/about', [ViewController::class, 'view_about'])->name('about');

Route::get('/shop', [ViewController::class, 'view_shop'])->name('shop');

Route::get('/shop/{product}', [ViewController::class, 'view_product'])->name('product');

Route::get('/contact', [ViewController::class, 'view_contact'])->name('contact');

Route::prefix('admin')->group(function () {
    Route::get('/', [ViewController::class, 'view_dashboard'])->name('dashboard');
    Route::resource('/roles', RoleController::class);
    Route::resource('/users', UserController::class);
});



