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


Route::get('/profile', function () {
    return view('/profile');
});

Route::resource('savings',\App\Http\Controllers\SavingController::class);

Route::get('/transactions', function () {
    return view('/transactions');
});

Route::resource('catagories',\App\Http\Controllers\CatagorieController::class);

use App\Http\Controllers\TransactionController;

Route::post('/transfer-funds', [TransactionController::class, 'transferFunds']);
