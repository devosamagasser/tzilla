<?php

namespace App\Http\Controllers;

use App\Models\Eat;
use App\Models\OurImpact;
use App\Models\PageSubTitle;

class EatController extends Controller
{

    public function bahareya()
    {
        $data['data'] = Eat::where('type', 'bahareya')->first();
        if(!$data['data']) abort(404);
        $data['images'] = explode(",", $data['data']->images);
       // dd($data);
       $data['subTitle'] = PageSubTitle::first();

        return view('eat_drink-bahareya', compact('data'));
    }

    public function camp()
    {
        $data['data'] = Eat::where('type', 'camp')->first();
        // dd($data['data']->banner);
        if(!$data['data']) abort(404);

        $data['images'] = explode(",", $data['data']->images);
        $data['subTitle'] = PageSubTitle::first();

        return view('eat_drink-camp', compact('data'));
    }

    public function lodge()
    {
        $data['data'] = Eat::where('type', 'lodge')->first();
        if(!$data['data']) abort(404);

        $data['images'] = explode(",", $data['data']->images);
        $data['subTitle'] = PageSubTitle::first();

        return view('eat_drink-lodge', compact('data'));
    }
}
