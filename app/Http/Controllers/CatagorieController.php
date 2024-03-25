<?php

namespace App\Http\Controllers;

use App\Models\Catagorie;
use App\Http\Requests\StoreCatagorieRequest;
use App\Http\Requests\UpdateCatagorieRequest;

class CatagorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('catagories/index2')->with([
           'catagories' => catagorie::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/catagories/create')->with([
            'catagories' => catagorie::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCatagorieRequest $request)
    {
        $catagorie = new catagorie();
        $catagorie->name = $request->input('name');
        $catagorie->user_id = $request->input('user_id');
        $catagorie ->save();
        return redirect('/catagories');
    }

    /**
     * Display the specified resource.
     */
    public function show(Catagorie $catagorie)
    {
        dd($catagorie);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Catagorie $catagorie)
    {
        return view('catagories.edit')->with([
            'catagories' => catagorie::all(),
            'catagories' => $catagorie
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCatagorieRequest $request, Catagorie $catagorie)
    {

            $catagorie->name = $request->input('name');
            $catagorie->user_id = $request->input('user_id', 0);
            $catagorie ->save();
            return redirect('/catagories');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catagorie $catagorie)
    {
        $catagorie->delete();

        return redirect('/catagories');
    }
}
