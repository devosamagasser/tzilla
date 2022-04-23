<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\OurImpact;
use App\Models\WhoWeAre;
use Illuminate\Http\Request;

class OurImpactController extends Controller
{

    public function index()
    {
        $data = OurImpact::first();
      
        return view('our-impact', compact('data'));
    }
}
