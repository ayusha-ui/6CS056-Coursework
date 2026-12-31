<?php

use Illuminate\Support\Facades\Route;
use App\Models\FeaturedArtist;

Route::get('/', function () {
    $featured = FeaturedArtist::all();

    return view('welcome', compact('featured'));
})->name('home');

// Login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Registration page
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
