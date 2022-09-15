<?php

namespace App\Http\Controllers;

use App\Models\ActivitiesCamp;
use App\Models\ActivitiesBahareya;


class ActivitiesBahareyaController extends Controller
{

    public function index()
    {
        $data = ActivitiesBahareya::first();
       // dd($data);
        return view('activities-bahareya', compact('data'));
    } 
   
}
