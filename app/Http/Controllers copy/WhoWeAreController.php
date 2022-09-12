<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\WhoWeAre;
use Illuminate\Http\Request;

class WhoWeAreController extends Controller
{

    public function index()
    {
        $data = WhoWeAre::first();
      
        return view('who-we-are', compact('data'));
    }
}
