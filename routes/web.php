<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckAdmin;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::get('/home', [BooksController::class, 'index'])->middleware('auth')->name('books.index');

Route::post('/registration', [UserController::class, 'registration'])->name('users.registration');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/registration', [UserController::class, 'show_registration'])->name('users.show_registration');
Route::get('/login', [UserController::class, 'show_login'])->name('users.show_login');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/add_book', [BooksController::class, 'create'])->name('books.create');
Route::post('/add_book', [BooksController::class, 'store'])->name('books.store');
Route::get('/edit_book/{id}', [BooksController::class, 'edit'])->name('books.edit');
Route::post('/edit_book/{id}', [BooksController::class, 'update'])->name('books.update');
Route::get('/book/{id}', [BooksController::class, 'show'])->name('books.show');
Route::post('/book/{id}', [BooksController::class, 'destroy'])->name('books.destroy');

Route::get('/add_review/{book}', [BooksController::class, 'create_review'])->name('reviews.create');
Route::post('/add_review', [BooksController::class, 'store_review'])->name('reviews.store');
Route::get('/edit_review/{id}', [BooksController::class, 'edit_review'])->name('reviews.edit');
Route::post('/edit_review/{id}', [BooksController::class, 'update_review'])->name('reviews.update');
Route::post('/review/{id}', [BooksController::class, 'destroy_reviews'])->name('reviews.destroy');



