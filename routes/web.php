<?php

use Illuminate\Support\Facades\Route;

// Home page (welcome)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login page and authentication
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);

// Registration page and account creation
Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Logout route
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// Protected routes - require authentication
Route::middleware('auth')->group(function () {
    // User dashboard
    Route::get('/user/dashboard', function () {
        return view('users');
    })->name('user.dashboard');

    // Book resource routes - INDEX (accessible to all authenticated users)
    Route::get('/books', [\App\Http\Controllers\BookController::class, 'index'])->name('books.index');

    // Admin book management routes (must come before wildcard {book} routes)
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin');
        })->name('admin.dashboard');

        // Explicit routes before wildcard to avoid collision
        Route::get('/books/create', [\App\Http\Controllers\BookController::class, 'create'])->name('books.create');
        Route::post('/books', [\App\Http\Controllers\BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [\App\Http\Controllers\BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [\App\Http\Controllers\BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [\App\Http\Controllers\BookController::class, 'destroy'])->name('books.destroy');
    });

    // Book detail route (show - wildcard, comes after explicit admin routes)
    Route::get('/books/{book}', [\App\Http\Controllers\BookController::class, 'show'])->name('books.show');

    // Favorite routes
    Route::post('/books/{book}/favorite', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('books.favorite');
    Route::get('/favorites', [\App\Http\Controllers\FavoriteController::class, 'userFavorites'])->name('user.favorites');

    // Borrow/Reservation routes
    Route::post('/books/{book}/request', [\App\Http\Controllers\BorrowRequestController::class, 'create'])->name('books.request');
    Route::get('/requests', [\App\Http\Controllers\BorrowRequestController::class, 'userRequests'])->name('user.requests');
    Route::delete('/requests/{borrowRequest}', [\App\Http\Controllers\BorrowRequestController::class, 'cancel'])->name('requests.cancel');
});

