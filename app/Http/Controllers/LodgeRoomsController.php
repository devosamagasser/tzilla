<?php

namespace App\Http\Controllers;

use App\Models\LodgeRoom;
use App\Models\PageSubTitle;

class LodgeRoomsController extends Controller
{

    public function index()
    {
        $data['LodgeRoom'] = LodgeRoom::get();
        $data['subTitle'] = PageSubTitle::first();

       // dd($data);
        return view('lodge-rooms', compact('data'));
    }
}
