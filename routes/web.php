<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Nama : " . $nama;
});

Route::get('/user', [UserController::class, 'index']);

Route::get('/', [HomeController::class, 'index']);