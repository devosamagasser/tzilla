<?php

namespace App\Http\Controllers;

use App\Models\SaharinaActivity;
use App\Models\TzilaCamp;
use App\Models\TzilaLodge;

class SaharinaActivitiesController extends Controller
{

    public function index()
    {
        $data = SaharinaActivity::with('bahariyas','fayoums')->first();
       // dd($data);
        return view('saharina-activities', compact('data'));
    }
}
