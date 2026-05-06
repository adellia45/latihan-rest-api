<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//panggil ProductsController sebagai object
use App\Http\Controllers\ProductsController;
//panggil UserController sebagai object
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//route untuk login
Route::post('/login',[UserController::class,'login']);

Route::middleware(['jwt-auth'])->group(function() {

//Buat route untuk menambahkan data produk
Route::post('/products',[ProductsController::class,'store']);

//route untuk menampilkan data produk keseluruhan
Route::get('/products',[ProductsController::class,'showAll']);

//route untuk menampilkan data produk berdasarkan ID
Route::get('/products/{id}',[ProductsController::class,'showById']);

//route untuk menampilkan data produk berdasarkan nama
Route::get('/products/search/products_name={products_name}',[ProductsController::class,'showByName']);

//route json akan dikirim jika inputan benar
Route::put('/products/{id}',[ProductsController::class,'update']);

//route untuk menghapus daya produk berdasarkan ID produk
Route::delete('/products/{id}',[ProductsController::class,'delete']);


});