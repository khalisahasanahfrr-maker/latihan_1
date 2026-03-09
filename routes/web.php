<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/gallery', fn () => view('gallery'));
Route::get('/contact', fn () => 'Contact');
Route::get('/about', fn () => view('about'));
Route::get('/user/{id}/{name}', function ($id, $name) {
return "My id is {$id} and my name is {$name}";
})->whereNumber('id')->whereAlpha('name');
