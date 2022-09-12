<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\OurImpact;

class OfferController extends Controller
{

    public function index()
    {
        $data['bahariya'] = Offer::where('type',"Bahariya's")->get();
        $data['lodge'] = Offer::where('type',"Lodge's")->get();
        $data['camp'] = Offer::where('type',"Camp's")->get();
      //  dd($data);
        return view('offers', compact('data'));
    }
    
    public function show($id)
    {
        $data = Offer::where('id',$id)->first();
        $related = Offer::where('type',$data->type)->take(3)->get();
       
        return view('offers-inner', compact('data','related'));
    }
}
