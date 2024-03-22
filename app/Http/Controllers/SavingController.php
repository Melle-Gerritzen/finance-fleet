<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Http\Requests\StoreSavingRequest;
use App\Http\Requests\UpdateSavingRequest;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('savings/index')->with([
            'savings' => saving::all(),
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('savings/create')->with([
            'savings' => saving::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSavingRequest $request)
    {
        $saving = new saving();
        $saving->name = $request->input('fname');
        $saving->user_id = auth()->user()->id;
        $saving->amount = $request->input('amount');
        $saving ->save();
        return redirect('/savings');
    }

    /**
     * Display the specified resource.
     */
    public function show(Saving $saving)
    {
        dd($saving);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Saving $saving)
    {
        return view('savings.edit')->with([
            'users' => Saving::all(),
            'savings' => $saving
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSavingRequest $request, Saving $saving)
    {
        $saving->name = $request->input('name');
        $saving->user_id = $request->input('user_id', 0);
        $saving ->save();
        return redirect('/savings');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Saving $saving)
    {
        $saving->delete();

        return redirect('/savings');
    }
}
