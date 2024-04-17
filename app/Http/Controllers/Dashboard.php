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
        $transaction=Transaction::all();

        if ($request->get('year') !=null){
            $transaction = Transaction::whereYear('date', '=',$request->get('year'))->get();
        }
        if ($request->get('catagory') !=null) {
            $transaction = Transaction::where('catagory_id', '=', $request->get('catagory'))->get();
        }
            return view('dashboard')->with([
            'catagories' => Catagorie::all(),
            'transactions' =>$transaction,

        ]);
    }
}
