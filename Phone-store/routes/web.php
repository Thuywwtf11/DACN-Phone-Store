<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Trang mặc định → login
Route::get('/', function () {
    return redirect()->route('login');
});

// Đăng ký
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Đăng nhập
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Trang chủ (check session bên trong controller)
Route::get('/home', [AuthController::class, 'home'])->name('home');
