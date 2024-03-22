<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function() {
    return redirect("/dashboard");
});

Route::get('/about', function () {
    return view('/about');
});

Route::get('/dashboard', function () {
    return view('/dashboard');
});

Route::get('/submit', function () {
    return view('/dashboard');
});

Route::get('/bankaccount', function () {
    return view('/bankaccount');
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

Route::get('/category', function () {
    return view('/category');
});

use App\Http\Controllers\TransactionController;

Route::post('/transfer-funds', [TransactionController::class, 'transferFunds']);
