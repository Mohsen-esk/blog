<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController; // اضافه کردن کنترلر صفحه اصلی
use Illuminate\Support\Facades\Route;

// صفحه اصلی
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route های احراز هویت
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Route های مدیریت مقالات و دسته‌بندی‌ها
    Route::resource('articles', ArticleController::class);
    Route::resource('categories', CategoryController::class);
    
    // داشبورد کاربری
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    

           Route::get('/contact', function () {
        return view('contact');
    })->name('contact');


           Route::get('/about', function () {
        return view('about');
    })->name('about');

    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update')->middleware('auth');
});