<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontEndController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontEndController::class, 'show_index'])->name('home');
Route::get('/{id}/product', [FrontEndController::class, 'show_product'])->name('show_product');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
