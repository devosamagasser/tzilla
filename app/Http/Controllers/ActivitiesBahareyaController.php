<?php

namespace App\Http\Controllers;

use App\Models\ActivitiesCamp;
use App\Models\ActivitiesLodge;
use App\Models\ActivitiesBahareya;


class ActivitiesBahareyaController extends Controller
{

    public function index()
    {
        $data = ActivitiesBahareya::first();

      //  $array = explode("\n", $data->bahariya_extry);

       // dd($array);
        return view('activities-bahareya', compact('data'));
    }

    public function camp()
    {
        $data = ActivitiesCamp::get();
     
        return view('activities-camp', compact('data'));
    } 
      public function lodge()
    {
        $data = ActivitiesLodge::get();
     
        return view('activities-lodge', compact('data'));
    }
}
