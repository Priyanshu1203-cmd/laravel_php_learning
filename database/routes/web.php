<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentsController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('users',[UserController::class,'queries']);


