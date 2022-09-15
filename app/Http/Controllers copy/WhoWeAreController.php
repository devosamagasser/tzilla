<?php

namespace App\Http\Controllers;

use App\Models\WhoWeAre;

class WhoWeAreController extends Controller
{

    public function index()
    {
        $data = WhoWeAre::first();
       
        return view('who-we-are', compact('data'));
    }
}
