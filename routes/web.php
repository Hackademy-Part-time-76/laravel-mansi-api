<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'homepage']);
Route::get('/category/{id}', [PageController::class, 'category'])->name('category');
Route::get('/anime/{id}', [PageController::class, 'anime'])->name('anime');

Route::get('/prodotti', function () {
    return Product::all();
});
