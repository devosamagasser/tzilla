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
        $data['ourImpact'] = OurImpact::first();
        $data['images'] = explode(",", $data['ourImpact']->images);

      
        return view('our-impact', compact('data'));
    }
}
