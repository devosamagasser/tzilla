<?php

namespace App\Http\Controllers;

use App\Models\TzilaBahareya;

class TzilaBahareyaController extends Controller
{

    public function index()
    {
        $data['TzilaBahareya'] = TzilaBahareya::first();
        $data['images'] = explode(",", $data['TzilaBahareya']->images);

        return view('tzila-bahareya', compact('data'));
    }
}
