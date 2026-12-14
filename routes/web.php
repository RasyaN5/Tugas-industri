<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/login',[AuthController::class,'showLogin'])->name('showlogin');
Route::post('/login',[AuthController::class,'login'])->name('login');
// Route::middleware('auth')->group(function (){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::resource('siswa', SiswaController::class);
