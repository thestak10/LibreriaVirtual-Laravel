<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoginController;


Route::get('/', [BookController::class, 'index'])->name('books.index');

//mostrar detalle libro
Route::get('/detailBook/{book}', [BookController::class, 'show'])->name('book.show');

//rutas del login y registro

Route::get('/login',[LoginController::class,'index'])->name('login');    //me lleva a la vista del login

Route::post('/login',[LoginController::class,'login'])->name('login.post');     //enviar datos del login

Route::post('/logout',[LoginController::class,'logout'])->name('logout');    //cerrar session

Route::get('/register',[RegisterController::class,'index'])->name('register.index');    //me lleva a la vista del registro

Route::post('/register',[RegisterController::class,'register'])->name('register.post');     //envio los datos registro


// rutas carrito

Route::get('/cart',[CartController::class,'index'])->name('cart.index');

Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::post('/cart/add/{book}',[CartController::class,'add'])->name('cart.add');

Route::get('/cart/increase/{id}',[CartController::class,'increaseCart'])->name('cart.increase');

Route::get('/cart/decrease/{id}',[CartController::class,'decreaseCart'])->name('cart.decrease');

Route::post('/cart/remove/{id}',[CartController::class,'remove'])->name('cart.remove');

Route::get('/cart/checkout',[CartController::class,'checkout'])     //Comprobamos con middleware que el usuario este logueado para poder comprar los libros
    ->middleware('auth')
    ->name('cart.checkout');

//Procesar pedido para generar factura

Route::post('/process-order',[CartController::class,'processOrder'])
    ->middleware('auth')
    ->name('cart.process');

//Ruta facturas

Route::get('/purchases', [CartController::class, 'myPurchases'])
    ->middleware('auth')
    ->name('cart.purchases');

Route::get('/purchases/invoice/{id}', [CartController::class, 'showInvoice'])
    ->middleware('auth')
    ->name('cart.invoice');

