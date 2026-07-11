<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('landing');
});

Route::get('/berita', [ArticleController::class, 'index']);

// Tambahkan Route baru ini untuk halaman kontak pengaduan
Route::get('/kontak', function () {
    return view('kontak');
});