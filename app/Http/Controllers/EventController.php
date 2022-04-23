<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{

    public function index()
    {
        $data = Event::first();
      
        return view('events', compact('data'));
    }
}
