<?php
Route::get('/about', function () {
    return view('/about');
});



use Illuminate\Support\Facades\Route;
Route::middleware('auth')->group(function (){Route::get('/home', function() {
    return redirect("/dashboard");
});

    Route::get('/banks', function () {
        return view('/banks');
    });

    Route::get('/dashboard', function () {
        return view('/dashboard');
    });

    Route::get('/submit', function () {
        return view('/dashboard');
    });

    Route::get('/customers', function () {
        return view('/customer.index3');
    });


    Route::resource('savings',\App\Http\Controllers\SavingController::class);

    Route::resource('transactions',\App\Http\Controllers\TransactionController::class);

    Route::resource('catagories',\App\Http\Controllers\CatagorieController::class);


    Route::get('/edit', function () {
        return view('/edit');
    });




    Route::post('/transfer-funds',[ \App\Http\Controllers\TransactionController::class, 'transferFunds']);
});

Route::get('/', function () {
    return view('home');
});



