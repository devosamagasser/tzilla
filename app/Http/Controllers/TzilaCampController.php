<?php

namespace App\Http\Controllers;

use App\Models\TzilaCamp;

class TzilaCampController extends Controller
{

    public function index()
    {
        $data = TzilaCamp::first();
      
       //  view('tzila-camp', compact('data'));
        return view('tzila-camp', compact('data'));
    }
}
