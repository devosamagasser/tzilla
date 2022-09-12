<?php

namespace App\Http\Controllers;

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
}
