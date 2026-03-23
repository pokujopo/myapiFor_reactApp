<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\betmakinController;
use App\Http\Controllers\ProfolioController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/make_payment', [betmakinController::class, 'makePayment']);

Route::post('/post_project', [ProfolioController::class, 'post_project']);
Route::get('/get_project', [ProfolioController::class, 'get_project']);
Route::get('/search', [ProfolioController::class, 'search']);


Route::post('/detect_view', [ProfolioController::class, 'detect_view']);
Route::get('count_view/{id}', [ProfolioController::class, 'count_view']);


Route::post('/detect_like', [ProfolioController::class, 'detect_like']);
Route::get('count_like/{id}', [ProfolioController::class, 'count_like']);