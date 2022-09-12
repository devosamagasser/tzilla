<?php

namespace App\Http\Controllers;

use App\Models\TzilaLodge;

class TzilaLodgeController extends Controller
{

    public function index()
    {
        $data['TzilaLodge'] = TzilaLodge::first();
        $data['images'] = explode(",", $data['TzilaLodge']->images);

       //  view('tzila-camp', compact('data'));
        return view('tzila-lodge', compact('data'));
    }
}
