<?php

namespace App\Http\Controllers;

use App\Models\TzilaBahareya;

class TzilaBahareyaController extends Controller
{

    public function index()
    {
        $data = TzilaBahareya::first();
      
        return view('tzila-bahareya', compact('data'));
    }
}
