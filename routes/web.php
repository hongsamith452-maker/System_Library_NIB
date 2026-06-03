<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

// Public Routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/explore', [HomeController::class, 'explore']);
Route::get('/search', [HomeController::class, 'search']);
Route::get('/cat_search/{id}', [HomeController::class, 'cat_search']);

// Authenticated Users
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [AdminController::class, 'index']);

    Route::get('/borrow_books/{id}', [HomeController::class, 'borrow_books']);
    Route::get('/book_history', [HomeController::class, 'book_history']);
    Route::get('/cancel_reg/{id}', [HomeController::class, 'cancel_reg']);
});

// Admin Only
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/category_page', [AdminController::class, 'category_page']);
    Route::post('/add_category', [AdminController::class, 'add_category']);
    Route::get('/cat_delete/{id}', [AdminController::class, 'cat_delete']);
    Route::get('/edit_category/{id}', [AdminController::class, 'edit_category']);
    Route::post('/update_category/{id}', [AdminController::class, 'update_category']);

    Route::get('/add_book', [AdminController::class, 'add_book']);
    Route::post('/store_book', [AdminController::class, 'store_book']);
    Route::get('/show_book', [AdminController::class, 'show_book']);
    Route::get('/book_delete/{id}', [AdminController::class, 'book_delete']);
    Route::get('/edit_book/{id}', [AdminController::class, 'edit_book']);
    Route::put('/update_book/{id}', [AdminController::class, 'update_book']);

    Route::get('/borrow_request', [AdminController::class, 'borrow_request']);
    Route::get('/approv_book/{id}', [AdminController::class, 'approv_book']);
    Route::get('/return_book/{id}', [AdminController::class, 'return_book']);
    Route::get('/rejected_book/{id}', [AdminController::class, 'rejected_book']);
});

// Jetstream Dashboard
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});