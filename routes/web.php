<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productcontroller;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\chartcontroller;
use App\Http\Controllers\paymentcontroller;


Route::get('/prods/create',[productcontroller::class,'create'])->name('product.form');
Route::get('/prods', [productcontroller::class, 'index'])-> name('products');
Route::get('/prods/search',[productcontroller::class,'search'])->name('product.search');
Route::get('/prods/{id}',[productcontroller::class,'show'])->name('product.show');
Route::post('/prods/store',[productcontroller::class,'store'])->name('product.add');
Route::get('/prods/{id}/del',[productcontroller::class,'del'])->name('product.del');
Route::get('/prods/{id}/edit',[productcontroller::class,'edit'])->name('product.edit');
Route::post('/prods/{id}/edit',[productcontroller::class,'update'])->name('product.update');

Route::post('/login',[authcontroller::class,'verif'])->name('verif.user');
Route::get('/login',[authcontroller::class,'showauth'])->name('user.auth');
Route::get('/logout', [authcontroller::class, 'logout'])->name('logout');


Route::get('/chart', [chartcontroller::class, 'showcart'])->name('showcart');
Route::post('/chart/add', [chartcontroller::class, 'addtocart'])->name('addtocart');

Route::post('/order', [chartcontroller::class, 'order'])->name('order');

Route::get('/payment', [paymentcontroller::class, 'index'])->name('payment');


Route::get('/invoice/{id}', [chartcontroller::class, 'invoice'])->name('invoice');
