<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/whatis', function () {
    return view('whatis');
});
Route::get('/law', function () {
    return view('law');
});
Route::get('/enforcer', function () {
    return view('enforcer');
});
Route::get('/contact', function () {
    return view('contact');
});