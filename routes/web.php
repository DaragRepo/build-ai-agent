<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'About Me';
});

Route::get('/contact', function () {
    return 'Contact Me';
});
