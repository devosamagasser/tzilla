<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Home;
use App\Models\HomeBanner;

class HomeController extends Controller
{

    public function index()
    {
        $data['banners'] = HomeBanner::get();
        $data['home'] = Home::get();

        return view('index', compact('data'));
    }
}
