<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

// Endpoint untuk Daftar Buku, Sorting, dan Paginasi dengan Validasi (TA Poin 2, 3, 4)
Route::get('/books', [BookController::class, 'index']);

// Endpoint Filter Berdasarkan Rentang Tahun Terbit (TA Poin 1)
Route::get('/books/filter/year-range', [BookController::class, 'filterByYearRange']);

// Endpoint untuk Pencarian dan Filter yang Sudah Ada
Route::get('/books/search', [BookController::class, 'search']); 
Route::get('/books/filter/year', [BookController::class, 'filterByYear']); 
Route::get('/books/filter', [BookController::class, 'filterByPublisherAndAuthor']);