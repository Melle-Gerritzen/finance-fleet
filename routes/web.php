<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function() {
    return redirect("/dashboard");
});

//Route::get('/auth/register', function () {
//    return view('/auth/register');
//});
//
//Route::get('/auth/login', function () {
//    return view('/auth/login');
//});
Route::get('/about', function () {
    return view('/about');
});

Route::get('/dashboard', function () {
    return view('/dashboard');
});


Route::get('/submit', function () {
    return view('/dashboard');
});
Route::get('/bankAccount', function () {
    return view('/bankAccount');
});
Route::get('/profile', function () {
    return view('/profile');
});
Route::get('/savings', function () {
    return view('/savings');
});
Route::get('/transactions', function () {
    return view('/transactions');
});
