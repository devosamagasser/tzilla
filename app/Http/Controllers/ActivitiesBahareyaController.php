<?php

namespace App\Http\Controllers;

use App\Models\ActivitiesCamp;
use App\Models\ActivitiesLodge;
use App\Models\ActivitiesBahareya;
use App\Models\PageSubTitle;

class ActivitiesBahareyaController extends Controller
{

    public function index()
    {
        $data['ActivitiesBahareya'] = ActivitiesBahareya::get();
        $data['subTitle'] = PageSubTitle::first();

        return view('activities-bahareya', compact('data'));
    }

    public function camp()
    {
        $data['ActivitiesCamp'] = ActivitiesCamp::get();
        $data['subTitle'] = PageSubTitle::first();

        return view('activities-camp', compact('data'));
    } 
      public function lodge()
    {
        $data['ActivitiesLodge'] = ActivitiesLodge::get();
        $data['subTitle'] = PageSubTitle::first();

        return view('activities-lodge', compact('data'));
    }
}
