<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return view('admin');
})->name('admin');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/photos', function () {
    return view('photos');
})->name('photos');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');