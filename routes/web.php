<?php
Route::get('/about', function () {
    return view('/about');
});

use Illuminate\Support\Facades\Route;
Route::middleware('auth')->group(function (){Route::get('/home', function() {
    return redirect("/dashboard");
});
    Route::get('/dashboard', [\App\Http\Controllers\Dashboard::class, 'index'])->name('dashboard');
    Route::get('/submit', function () {
        return view('/dashboard');
    });
    Route::resource('customers',\App\Http\Controllers\CustomerController::class);
    Route::get('/edit', function () {
        return view('/edit');
    });
    Route::resource('savings',\App\Http\Controllers\SavingController::class);

    Route::resource('banks/create',\App\Http\Controllers\BankController::class);

    Route::resource('transactions',\App\Http\Controllers\TransactionController::class);
    Route::resource('catagories',\App\Http\Controllers\CategorieController::class);
    Route::get('/edit', function () {
        return view('/edit');
    });
    Route::post('/transfer-funds',[ \App\Http\Controllers\TransactionController::class, 'transferFunds']);
});
Route::get('/', function () {
    return view('home');
});
