<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/', function () {
    return view('gallery');
});
Route::get('/', function () {
    return view('about');
});
