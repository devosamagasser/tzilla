<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\WhoWeAre;
use Illuminate\Http\Request;

class WhoWeAreController extends Controller
{

    public function index()
    {
        $data['WhoWeAre'] = WhoWeAre::first();
        if (!$data['WhoWeAre']) {
            return abort(404);
        }
        $data['top'] = explode(",", $data['WhoWeAre']->top_images);
        $data['down'] = explode(",", $data['WhoWeAre']->down_images);

        return view('who-we-are', compact('data'));
    }
}
