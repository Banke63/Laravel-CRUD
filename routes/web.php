<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/register',[AuthController::class,'Showregister'])->name('register');
Route::post('/register',[AuthController::class,'register']);
Route::get('/login',[AuthController::class,'showlogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
Route::get('/',[ProductController::class,'index'])->name('products.index');
Route::get('products/create',[ProductController::class,'create'])->name('products.create');
Route::post('products/store',[ProductController::class,'store'])->name('products.store');
Route::get('products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('products/{id}/edit',[ProductController::class,'edit'])->name('products.edit');
Route::put('products/{id}/update',[ProductController::class,'update'])->name('products.update');
// Route::get('products/{id}/delete',[ProductController::class,'destroy'])->name('products.delete');
Route::delete('products/{id}/delete',[ProductController::class,'destroy'])->name('products.delete');
Route::get('search',[ProductController::class,'search']);
});


