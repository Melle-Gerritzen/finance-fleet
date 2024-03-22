<?php

namespace App\Http\Controllers;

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
            return view('transactions/index')->with([
                'transactions' => Transaction::all(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('transactions.create')->with([
                'members' => Member::all(),
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $project = new Transaction();
        $project->member_id = $request->input('member_id');
        $project->name = $request->input('title', 0);
        $project->description =$request->input('description',0);
        $project->active = $request->input('active', 0);
        $project->save();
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
                'members' => Member::all(),
                'transaction' => $transaction
            ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
            $transaction->member_id = $request->input('member_id');
            $transaction->title = $request->input('title', 0);
            $transaction->description =$request->input('description',0);
            $transaction->active = $request->input('active', 0);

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
