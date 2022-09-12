<?php

namespace App\Http\Controllers;

use App\Models\LodgeRoom;
use App\Models\BahareyaRoom;

class BahareyaRoomsController extends Controller
{

    public function index()
    {
        $data = BahareyaRoom::get();
       // dd($data);
        return view('bahareya-rooms', compact('data'));
    }
}
