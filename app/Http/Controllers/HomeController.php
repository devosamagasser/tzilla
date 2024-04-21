<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\SaharinaMail;
use App\Notifications\SaharinaNotification;
use DateTime;
use App\Models\Home;
use App\Models\Offer;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\HomeImage;
use App\Models\HomeOffer;
use App\Models\HomeBanner;
use App\Models\RequestData;
use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;
use App\Models\PageSubTitle;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;


class HomeController extends Controller
{

    public function index()
    {
        $data['banners'] = HomeBanner::get();
        $data['home'] = Home::get();
        $data['galleries'] = Gallery::get();
        $data['offers'] = Offer::take(6)->orderBy('id','DESC')->get();
        $data['subTitle'] = PageSubTitle::first();

       // dd($data);
        // str_ireplace
        return view('index', compact('data'));
    }

    public function contact(Request $request)
    {
        $contact = Contact::create($request->all());

        if ($contact->type == "Tzila Bahariya") {
            Mail::to('bahariya@tzila.com')->send(new ContactMail($contact));
        } elseif ($contact->type == "Tzila Lodge") {
            Mail::to('lodge@tzila.com')->send(new ContactMail($contact));
        } elseif ($contact->type == "Tzila Camp") {
            Mail::to('Reservations@tzila.com')->send(new ContactMail($contact));
        }
        
        // dd($request->all());
        return back()->with('success', 'Welcome to the family!');
    }

    public function booking(BookRequest $request)
    {

        $rules = array(
            'from' => 'required|after:yesterday',
            'to' => 'required|after:form',
            'destination' => 'required',
            'adults_number' => 'required|gt:0',
            'children' => 'required',
    );

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails())
    {
        //dd($validator);
        return Redirect::to('/')->withInput()->withErrors($validator);
    }
       // dd($request->all());
        //Tzila Lodge: 541
        //Baharia: 540
        //Camp: 538"
        $date = new DateTime($request->from);
        $data_From = $date->format('d-m-Y');

        $date = new DateTime($request->to);
        $departure = $date->format('d-m-Y');

        $date = new DateTime(now());
        $now = $date->format('d-m-Y');

        if ($request->destination == 'tzila_bahariya') {
            $company = 540;
        } elseif ($request->destination == 'tzila_camp') {
            $company = 538;
        } elseif ($request->destination == 'tzila_lodge') {
            $company = 541;
        }

        $booking_data ="https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=DD/MM/YYYY&currency=EGP&max_num_rooms=10&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=" . $data_From ."&departure=" . $departure . "&hotel_selection=%7B%22dropdown%22:true,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=" . $company . "&selling_type=rooms&instances=". $company ."&rooms_info=%5B%7B%22id%22:0,%22adults%22:".$request->adults_number.",%22children%22:".$request->children.",%22children_ages%22:%5B%5D%7D%5D&specific_rooms_selling=false" ;
        //$booking_data = "https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=" . $data_From . "&currency=EGP&max_num_rooms=8&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=" . $data_From . "&departure=" . $departure . "&hotel_selection=%7B%22dropdown%22:false,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=541&selling_type=rooms&instances=" . $company . "&rooms_info=%5B%7B%22id%22:0,%22adults%22:" . $request->adults_number . ",%22children%22:".$request->children.",%22children_ages%22:%5B%5D%7D%5D&promo=111111&voucher=";
      //  dd($booking_data);
        //'https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=01-01-2023&currency=EGP&max_num_rooms=8&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=01-01-2024&departure=06-06-2022&hotel_selection=%7B%22dropdown%22:false,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=541&selling_type=rooms&instances=541&rooms_info=%5B%7B%22id%22:0,%22adults%22:55,%22children%22:0,%22children_ages%22:%5B%5D%7D%5D&promo=111111&voucher=';
        //'https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=01-01-2023&currency=EGP&max_num_rooms=8&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=02-02-2023&departure=04-03-2023&hotel_selection=%7B%22dropdown%22:false,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=541&selling_type=rooms&instances=540&rooms_info=%5B%7B%22id%22:0,%22adults%22:15,%22children%22:0,%22children_ages%22:%5B%5D%7D%5D&promo=111111&voucher='
        //return redirect(trim(str_replace(' ', '', "https://manage.kwentra.com/reservation/online/#/filter?company=155&lang=en-us&date_format=DD-MM-YYYY&currency=EGP&max_num_rooms=8&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=" . $data_From . "&departure=" . $departure . "&hotel_selection=%7B%22dropdown%22:false,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=541&selling_type=rooms&instances=" . $company . "&rooms_info=%5B%7B%22id%22:0,%22adults%22:" . $request->adults_number . ",%22children%22:".$request->children.",%22children_ages%22:%5B%5D%7D%5D&promo=111111&voucher=")));
        return redirect(trim($booking_data));


        //$booking_data = "https://manage.cloudinn.net/reservation/online/#/filter?company=155&lang=en-us&date_format=DD-MM-YYYY&currency=EGP&max_num_rooms=8&children_dropdown_list=true&child_age_dropdown_list=true&room_type=&selling_types=Rooms&arrival=30-03-2022&departure=31-03-2022&hotel_selection=%7B%22dropdown%22:false,%22allow_empty%22:false,%22destinations%22:false%7D&terminologies=%7B%22id%22:1,%22room%22:%22room%22,%22rooms%22:%22rooms%22,%22hotel%22:%22hotel%22,%22hotels%22:%22hotels%22%7D&selected_hotel=541&selling_type=rooms&instances=541&rooms_info=%5B%7B%22id%22:0,%22adults%22:1,%22children%22:0,%22children_ages%22:%5B%5D%7D%5D&promo=111111&voucher=";
        //        dd(trim($booking_data));
        $response = Http::get($booking_data);
        // $response = json_decode($response->getBody());
        //  dd($response);
        return back()->with('success', 'Thank you for Booking me!');
    }

    public function policy()
    {
        return view('reservation-policy');

    }
     public function contactUs()
    {
        return view('contact-us');

    } 
      public function sendRequest()
    {
        return view('request');

    } 
    public function sendContactUs(Request $request)
    {
        Con::create($request->all());

        return back()->with('success', 'Thank you for contacting me!');
    }
    
    public function send(Request $request)
    {
        $request_data = RequestData::create([
            'first_name' => $request->first_name,
            'email' => $request->email,
            'destination' => $request->destination,
            'subject' => $request->subject,
            'inquiry' => $request->inquiry,
        ]);
        // RequestData::where('id', $request_data->id)->first()->notify(new SaharinaNotification());
        // $request_data->notify(SaharinaNotification::class);
        Mail::to('info@saharina.co')->send(new SaharinaMail($request_data));
        return back()->with('success', 'Thank you for your email!');
    }
}
