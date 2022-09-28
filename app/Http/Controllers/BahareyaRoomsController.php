<?php

namespace App\Http\Controllers;

use App\Models\LodgeRoom;
use App\Models\BahareyaRoom;
use App\Models\PageSubTitle;

class BahareyaRoomsController extends Controller
{

    // {
    //     "options": {
    //         "assets/icons/2.png": "Food",
    //         "assets/icons/9.png": "Bad",
    //         "assets/icons/3.png": "Sanitizers",
    //         "assets/icons/5.png": "AC",
    //         "assets/icons/8.png": "Umbrella",
    //         "assets/icons/28.png": "Sofa",
    //          "assets/icons/26.png": "Light",
    //           "assets/icons/27.png": "Towel",
    //            "assets/icons/25.png": "Charger"
    //     }
    // }
    public function index()
    {
        $data['BahareyaRoom'] = BahareyaRoom::get();
        $data['subTitle'] = PageSubTitle::first();
        $data['images'] = explode(",", $data['subTitle']->bahariya_room_banners);

       // dd($data);
        return view('bahareya-rooms', compact('data'));
    }
}
