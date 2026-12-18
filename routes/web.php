<?php

use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpensesController;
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
Route::get('/dashboard' , [DashboardController ::class , 'index'])->name('dashboard')->middleware('auth');

// Category Page
Route::get('/category/data', [CategoriesController::class, 'getCategories'])->name('category.data')->middleware('auth');
Route::resource('category' , CategoriesController::class)->middleware('auth');

// Expense Page
Route::resource('expense' , ExpensesController::class)->middleware('auth');

// Profile Page
Route::get('/profile' , [SessionsController::class , 'show'])->name('profile')->middleware('auth');
Route::post('/profile' , [SessionsController::class , 'update'])->name('profile.update')->middleware('auth');

// Logout
Route::post('/logout', [DashboardController::class, 'destroy'])->name('logout')->middleware('auth');
