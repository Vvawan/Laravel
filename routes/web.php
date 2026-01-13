<?php

use Illuminate\Support\Facades\Route;

//import dari product
use App\http\Controllers\ProductController;

//  routes resource untuk prosuk
Route::resource('/products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});
