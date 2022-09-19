<?php

namespace App\Http\Controllers;

use App\Models\Eat;
use App\Models\OurImpact;

class EatController extends Controller
{

    public function bahareya()
    {
        $data['data'] = Eat::where('type', 'bahareya')->first();
        if(!$data['data']) abort(404);
        $data['images'] = explode(",", $data['data']->images);
       // dd($data);

        return view('eat_drink-bahareya', compact('data'));
    }

    public function camp()
    {
        $data['data'] = Eat::where('type', 'camp')->first();
        if(!$data['data']) abort(404);

        $data['images'] = explode(",", $data['data']->images);

        return view('eat_drink-camp', compact('data'));
    }

    public function lodge()
    {
        $data['data'] = Eat::where('type', 'lodge')->first();
        if(!$data['data']) abort(404);

        $data['images'] = explode(",", $data['data']->images);

        return view('eat_drink-lodge', compact('data'));
    }
}
