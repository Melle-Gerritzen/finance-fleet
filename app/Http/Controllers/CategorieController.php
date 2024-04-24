<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Http\Requests\StoreCatagorieRequest;
use App\Http\Requests\UpdateCatagorieRequest;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('catagories/index2')->with([
           'catagories' => Categorie::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('catagories.create')->with([
            'catagories' => Categorie::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCatagorieRequest $request)
    {
        $catagorie = new Categorie();
        $catagorie->name = $request->input('name');
        $catagorie->user_id = auth()->user()->id;
        $catagorie->save();
        return redirect('/catagories');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $catagorie)
    {
        dd($catagorie);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $catagory)
    {
        return view('catagories.edit')->with([
            'catagories' => Categorie::all(),
            'catagory' => $catagory
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCatagorieRequest $request, Categorie $catagory)
    {
            $catagory->name = $request->input('name');
            $catagory ->save();
            return redirect('/catagories');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $catagory)
    {
        $catagory->delete();

        return redirect('/catagories');
    }
}
