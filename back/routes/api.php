<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LikedItemsController;
use App\Http\Controllers\AddedItemsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Товары
Route::get('/items', [ItemController::class, 'index']);

// Избранное
Route::get('/liked', [LikedItemsController::class, 'index']);
Route::post('/liked', [LikedItemsController::class, 'store']);
Route::delete('/liked/{id}', [LikedItemsController::class, 'destroy']);

// Корзина
Route::get('/added', [AddedItemsController::class, 'index']);
Route::post('/added', [AddedItemsController::class, 'store']);
Route::patch('/added/{id}', [AddedItemsController::class, 'update']);
Route::delete('/added/{id}', [AddedItemsController::class, 'destroy']);
