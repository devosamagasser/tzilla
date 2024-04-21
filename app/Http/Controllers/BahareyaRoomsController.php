<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\BahareyaRoom;
use App\Models\PageSubTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class BahareyaRoomsController extends Controller
{

    // {
    //     "options": {
    //         "assets/icons/2.png": "Food",
    //         "assets/icons/9.png": "Bad",
    //         "assets/icons/3.png": "Sanitizers",
    //         "assets/icons/5.png": "AC",
    //         "assets/icons/8.png": "Umbrella",
    //         "assets/icons/28.png": "Sofa",
    //          "assets/icons/26.png": "Light",
    //           "assets/icons/27.png": "Towel",
    //            "assets/icons/25.png": "Charger"
    //     }
    // }
    public function index()
    {
        $data['BahareyaRoom'] = BahareyaRoom::get();
        $data['subTitle'] = PageSubTitle::first();
        $data['images'] = explode(",", $data['subTitle']->bahariya_room_banners);

      
       // dd($data);
        return view('bahareya-rooms', compact('data'));
    }

    public function book(Request $request, $id)
    {

        //dd($id);
        $rules = array(
            'from' => 'required|after:yesterday',
            'to' => 'required|after:from',
            'adults_number' => 'required|gt:0',
            'children' => 'required',
        );

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails())
        {
            //dd($validator);
            return Redirect::to('/bahareya-rooms')->withInput()->withErrors($validator);
        }
        $room = BahareyaRoom::where('id',$id)->first();
        $date = new DateTime($request->from);
        $data_From = $date->format('d-m-Y');

        $date = new DateTime($request->to);
        $departure = $date->format('d-m-Y');

        $room_id = $room->url;

        //$booking_data = "https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=YYYY-MM-DD&currency=EGP&max_num_rooms=1&children_dropdown_list=true&child_age_dropdown_list=false&room_type=".$room->url."&selling_types=Rooms&arrival=" . $data_From . "&departure=" . $departure . "&hotel_selection=%7B%22dropdown%22:true,%22allow_empty%22:true,%22destinations%22:true%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=540&selling_type=rooms&instances=540&rooms_info=%5B%7B%22id%22:0,%22adults%22:" . $request->adults_number . ",%22children%22:".$request->children.",%22children_ages%22:%5B%5D%7D%5D";
        
        $booking_data ="https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=DD/MM/YYYY&currency=EGP&max_num_rooms=10&children_dropdown_list=true&child_age_dropdown_list=true&room_type=" .  $room_id . "&selling_types=Rooms&arrival=" . $data_From ."&departure=" . $departure . "&hotel_selection=%7B%22dropdown%22:true,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=540&selling_type=rooms&instances=540&rooms_info=%5B%7B%22id%22:0,%22adults%22:".$request->adults_number.",%22children%22:".$request->children.",%22children_ages%22:%5B%5D%7D%5D&specific_rooms_selling=false" ;
        // dd($booking_data);
        return redirect($booking_data);
        // return redirect(trim($booking_data));
        

        $response = Http::get($booking_data);
        return back()->with('success', 'Thank you for Booking me!');
    }
}
