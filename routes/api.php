
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;

Route::apiResource('/posts', PostController::class);

// Product routes
Route::get('/products', [ProductController::class, 'index']);

// IMPORTANT: Queries route must be before {code}
Route::get('/v1/products/queries', [ProductController::class, 'queries']);

Route::get('/products/{code}', [ProductController::class, 'show']);

// Purchase routes
Route::get('/purchases', [PurchaseController::class, 'index']);
Route::get('/purchases/{id}', [PurchaseController::class, 'show']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
