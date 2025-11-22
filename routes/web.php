<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FormController;

Route::get('/', [OrderController::class, 'index']);
Route::post('/store', [FormController::class,'storeform']);
Route::post('/update', [OrderController::class, 'update']);
Route::post('/remove', [OrderController::class, 'destroy']);
Route::post('/dumb', [OrderController::class, 'dumbmanage']);