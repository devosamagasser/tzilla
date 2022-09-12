<?php

namespace App\Http\Controllers;

use App\Models\TzilaCamp;
use App\Models\TzilaLodge;

class TzilaLodgeController extends Controller
{

    public function index()
    {
        $data = TzilaLodge::first();
       //  view('tzila-camp', compact('data'));
        return view('tzila-lodge', compact('data'));
    }
}
