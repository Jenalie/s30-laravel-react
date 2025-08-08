<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;

Route::get('/roles', [RoleController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users', [UserController::class, 'index']);