<?php

namespace App\Http\Controllers;

use App\Models\CampRoom;
use App\Models\LodgeRoom;
use App\Models\BahareyaRoom;
use App\Models\PageSubTitle;

class CampRoomsController extends Controller
{

    public function index()
    {
        $data['CampRoom'] = CampRoom::get();
        $data['subTitle'] = PageSubTitle::first();

       // dd($data);
        return view('camp-rooms', compact('data'));
    }
}
