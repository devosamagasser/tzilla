<?php

namespace App\Http\Controllers;

use App\Models\TzilaCamp;
use App\Models\TzilaLodge;
use App\Models\PageSubTitle;
use App\Models\SaharinaActivity;

class SaharinaActivitiesController extends Controller
{

    public function index()
    {
        $data['SaharinaActivity'] = SaharinaActivity::with('bahariyas','fayoums')->first();      
          $data['subTitle'] = PageSubTitle::first();


       // dd($data);
        return view('saharina-activities', compact('data'));
    }
}
