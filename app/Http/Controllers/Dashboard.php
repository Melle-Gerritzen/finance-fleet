<?php

namespace App\Http\Controllers;

use App\Models\Catagorie;
use App\Models\Saving;
use App\Models\Transaction;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index(Request $request)
    {

        return view('dashboard')->with([
            'catagories' => Catagorie::all(),
            'transactions' => Transaction::whereYear('date', '=',$request->get('year'))->get()
        ]);
 
    }
}
