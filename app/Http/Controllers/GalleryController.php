<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\PageSubTitle;
use Illuminate\Http\Request;

class GalleryController extends Controller
{

    public function index()
    {
        $data['galleries'] = Gallery::get();
        $data['subTitle'] = PageSubTitle::first();

        return view('gallery', compact('galleries'));
    }
}
