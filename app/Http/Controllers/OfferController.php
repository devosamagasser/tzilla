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
      
        return view('offers', compact('data'));
    }
}
