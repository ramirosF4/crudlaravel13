<?php

use App\Http\Controllers\Productos;
use Illuminate\Support\Facades\Route;

Route::get('/',[Productos::class,"index"])->name("producto.index");
Route::get('/create',[Productos::class, "create"])->name("producto.create");
Route::post('/store', [Productos::class, "store"])->name("producto.store");
Route::get('/edit{id}',[Productos::class, "edit"])->name("producto.edit");
Route::put('/update/{id}',[Productos::class, "update"])->name("producto.update");
Route::get('/show/{id}',[Productos::class, "show"])->name("producto.show");
Route::delete('/destroy/{id}',[Productos::class, "destroy"])->name("producto.destroy");   