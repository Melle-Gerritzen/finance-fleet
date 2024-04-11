<?php

namespace App\Http\Controllers;

use App\Models\Catagorie;
use App\Models\Saving;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function index()
    {
        return view('dashboard')->with([
            'catagories' => Catagorie::all(),
        ]);

    }
}
