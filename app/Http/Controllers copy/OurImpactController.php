<?php

namespace App\Http\Controllers;

use App\Models\OurImpact;

class OurImpactController extends Controller
{

    public function index()
    {
        $data = OurImpact::first();

        return view('our-impact', compact('data'));
    }
}
