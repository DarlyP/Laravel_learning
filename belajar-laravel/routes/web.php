<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController; // <-- tambahkan ini

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    $biodata = [
        'nama' => 'John Doe',
        'email' => 'johndoe@gmail.com',
        'alamat' => '123 Main St, Cityville',
        'hobi' => ['Membaca', 'Bersepeda', 'Memasak']
    ];
    return view('pages.about', $biodata);
});   



Route::view('/contact', 'pages.contact');

// 1 controller untuk produk
Route::get('/product', [ProdukController::class, 'index']); // read data

Route::get('/product/create', [ProdukController::class, 'create']); // form tambah data

Route::post('/product', [ProdukController::class, 'store']); // simpan data

Route::get('/product/detail/{id}', [ProdukController::class, 'show']); // detail data

Route::get('/product/edit/{id}', [ProdukController::class, 'edit']); // form edit data

Route::put('/product/detail/{id}', [ProdukController::class, 'update']); // update data

Route::delete('/product/delete/{id}', [ProdukController::class, 'destroy']); // delete data