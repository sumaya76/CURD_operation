<?php

use App\Http\Controllers\ProductController;

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('categories', CategoryController::class);
// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');          // List products
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');  // Show create form
Route::post('/products', [ProductController::class, 'store'])->name('products.store');          // Store new product
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');   // Show edit form
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');    // Update product
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy'); // Delete product