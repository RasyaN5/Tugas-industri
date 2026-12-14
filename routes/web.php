<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;

// manip middleware
// Route::post('/logins',function(){
//     return view('siswa.login.loginsiswa');
// })->name('shows');

// home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// auth
Route::get('/login',[AuthController::class,'showLogin'])->name('showlogin');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

// crud
Route::resource('siswa', SiswaController::class);
