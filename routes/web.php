<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionsController;
use Illuminate\Support\Facades\Route;

// Index Page
Route::get('/', function () {
    return view('landing-page');
})->name('index');

// Register Page
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

// Login Page
Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');

// Dashboard Page
Route::get('/dashboard' , [DashboardController::class , 'dashboard'])->name('dashboard')->middleware('auth');

// Category Page
Route::get('/category' , [CategoryController::class , 'category'])->name('category')->middleware('auth');

// Expense Page
Route::get('/expense' , [ExpenseController::class , 'expense'])->name('expense')->middleware('auth');

// Logout
Route::post('/logout', [DashboardController::class, 'destroy'])->name('logout')->middleware('auth');
