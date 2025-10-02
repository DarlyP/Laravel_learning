<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\product_controller;


//route resource for products
Route::resource('/products', product_controller::class);

Route::get('/', function () {
    return view('welcome');
});
