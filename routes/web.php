<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', [BookController::class, 'webIndex'])->name('home');
Route::post('/books', [BookController::class, 'webStore'])->name('books.store');
Route::delete('/books/{id}', [BookController::class, 'webDestroy'])->name('books.destroy');
Route::put('/books/{id}', [BookController::class, 'webUpdate'])->name('books.update');
