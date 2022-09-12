<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\UpcomingEvent;

class EventController extends Controller
{

    public function index()
    {
        $data['event'] = Event::first();
        $data['upcoming_events'] = UpcomingEvent::get();
       // $data['images'] = $data['event']->slider_images;
        $data['images'] = explode(",", $data['event']->slider_images);
      //  dd($data);
        return view('events', compact('data'));
    }
}
