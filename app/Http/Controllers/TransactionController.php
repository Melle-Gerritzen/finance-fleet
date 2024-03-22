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
            return view('projects/index')->with([
                'projects' => Project::all(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('projects.create')->with([
                'members' => Member::all(),
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $project = new Project();
        $project->member_id = $request->input('member_id');
        $project->name = $request->input('title', 0);
        $project->description =$request->input('description',0);
        $project->active = $request->input('active', 0);
        $project->save();
        return redirect('/projects');
        //

        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
            dd($project);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
            return view('projects.edit')->with([
                'members' => Member::all(),
                'project' => $project
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
            $project->member_id = $request->input('member_id');
            $project->title = $request->input('title', 0);
            $project->description =$request->input('description',0);
            $project->active = $request->input('active', 0);

            return redirect('/projects');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $project->delete();

        return redirect('/projects');
    }
}
