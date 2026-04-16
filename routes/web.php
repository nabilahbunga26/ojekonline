<?php

use Doctrine\DBAL\Schema\Index;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\StoreMenuController;
use App\Http\Controllers\BerpergianController;
use App\Http\Controllers\StoreListController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/store-menus/{id}', [StoreMenuController::class, 'index'])->name('store-menus');
Route::get('/driver', [DriverController::class, 'index'])->name('driver');
Route::get('/barang', [BarangController::class, 'index'])->name('barang');
Route::get('/berpergian', [BerpergianController::class, 'index'])->name('berpergian');
Route::get('/store-list', [StoreListController::class, 'index'])->name('store-list');
