<?php

namespace App\Http\Controllers;

use App\Models\LodgeRoom;

class LodgeRoomsController extends Controller
{

    public function index()
    {
        $data = LodgeRoom::get();
       // dd($data);
        return view('lodge-rooms', compact('data'));
    }
}
