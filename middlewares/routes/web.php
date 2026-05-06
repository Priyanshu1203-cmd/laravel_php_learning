<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\CountryCheck;

Route::get('/', function () {
    return view('welcome');
});

Route::view('home','home')->middleware([AgeCheck::class,CountryCheck::class]);
Route::view('about','about');


// Route::view('home','home')->middleware('check1');


// Route::middleware('check1')->group(function(){
// Route::view('home','home');
// Route::view('about','about');
// Route::view('contact','about');
// Route::view('list','about');

// });