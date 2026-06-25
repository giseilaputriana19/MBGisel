<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::get('/tentang', fn() => view('tentang'));
Route::get('/menu', fn() => view('menu'));
Route::get('/sekolah', fn() => view('sekolah'));
Route::get('/galeri', fn() => view('galeri'));
Route::get('/berita', fn() => view('berita'));
Route::get('/kontak', fn() => view('kontak'));