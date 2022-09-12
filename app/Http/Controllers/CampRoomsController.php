<?php

namespace App\Http\Controllers;

use App\Models\CampRoom;
use App\Models\LodgeRoom;
use App\Models\BahareyaRoom;

class CampRoomsController extends Controller
{

    public function index()
    {
        $data = CampRoom::get();
       // dd($data);
        return view('camp-rooms', compact('data'));
    }
}
