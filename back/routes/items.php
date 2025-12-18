<?php

use App\Http\Controllers\ItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('catalog')->group(function () {
Route::get('/products', [ItemController::class, 'index']);
Route::get('/products/{product}', [ItemController::class, 'show']);
Route::post('/products/{product}/reserve', [ItemController::class, 'reserve']);
});

