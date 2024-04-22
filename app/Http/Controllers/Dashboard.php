<?php

namespace App\Http\Controllers;

use App\Models\Catagorie;
use App\Models\Saving;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index(Request $request)
    {
        $transaction = Transaction::query();

        if ($request->get('date') !=null){
            $transaction->whereYear('date', '=',Carbon::parse($request->get('date'))->year);
        }
        if ($request->get('category_id') !=null) {
            $transaction->where('category_id', '=', $request->get('category_id'));
        }
            return view('dashboard')->with([
            'catagories' => Catagorie::all(),
            'transactions' =>$transaction->get(),

        ]);
    }
}
