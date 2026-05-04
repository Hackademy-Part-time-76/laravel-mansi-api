<?php

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/prodotti', function () {
    return Product::all();
});

// Route::get('/prodotti/{id}', function ($id) {
//     return Product::find($id, 'id');
// });

// Route::get('/prodotti/{start_price}/{end_price}', function ($id) {
//     return Product::find($id, 'id');
// });
