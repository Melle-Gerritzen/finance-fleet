<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            return view('transactions/index1')->with([
                'transactions' => Transaction::all(),
                'catagories' => Categorie::all(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('transactions.create')->with([
                'transaction' => Transaction::all(),
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $transaction = new Transaction();
        $transaction->amount = $request->input('amount');
        $transaction->catagory_id = $request->input('catagory_id', 0);
        $transaction->user_id = auth()->user()->id;
        $transaction->descriptions =$request->input('description',0);
        $transaction->date = $request->input('date', 0);
        $transaction->save();
        return redirect('/transactions');
        //

        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
            dd($transaction);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
            return view('transactions.edit')->with([
                'transactions' => Transaction::all(),
                'transaction' => $transaction
            ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
            $transaction->amount = $request->input('amount');
            $transaction->catagory_id = $request->input('catagory_id', 0);
            $transaction->description =$request->input('description',0);
            $transaction->date = $request->input('date', 0);

            return redirect('/transactions');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect('/transactions');
    }
}
