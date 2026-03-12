<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::post('/user' , [UserController::class , 'store']);
Route::get('/user' , [UserController::class , 'index']);