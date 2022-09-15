<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/',[App\Http\Controllers\HomeController::class,'index'])->name('home');
Route::post('/contact',[App\Http\Controllers\HomeController::class,'contact'])->name('contact');
Route::post('/booking',[App\Http\Controllers\HomeController::class,'booking'])->name('booking');
Route::get('/reservation-policy',[App\Http\Controllers\HomeController::class,'policy'])->name('reservation-policy');
Route::get('/events',[App\Http\Controllers\EventController::class,'index'])->name('events');
Route::get('/gallery',[App\Http\Controllers\GalleryController::class,'index'])->name('gallery');
Route::get('/who-we-are',[App\Http\Controllers\WhoWeAreController::class,'index'])->name('who-we-are');
Route::get('/our-impact',[App\Http\Controllers\OurImpactController::class,'index'])->name('our-impact');
Route::get('/offers',[App\Http\Controllers\OfferController::class,'index'])->name('offers');
Route::get('/offers-inner/{id}',[App\Http\Controllers\OfferController::class,'show'])->name('offers-inner');
Route::get('/tzila-bahareya',[App\Http\Controllers\TzilaBahareyaController::class,'index'])->name('tzila-bahareya');
Route::get('/tzila-camp',[App\Http\Controllers\TzilaCampController::class,'index'])->name('tzila-camp');
Route::get('/tzila-lodge',[App\Http\Controllers\TzilaLodgeController::class,'index'])->name('tzila-lodge');
Route::get('/saharina-activities',[App\Http\Controllers\SaharinaActivitiesController::class,'index'])->name('saharina-activities');
Route::get('/activities-bahareya',[App\Http\Controllers\ActivitiesBahareyaController::class,'index'])->name('activities-bahareya');
Route::get('/activities-camp',[App\Http\Controllers\ActivitiesBahareyaController::class,'camp'])->name('activities-camp');
Route::get('/activities-lodge',[App\Http\Controllers\ActivitiesBahareyaController::class,'lodge'])->name('activities-lodge');
Route::get('/lodge-rooms',[App\Http\Controllers\LodgeRoomsController::class,'index'])->name('lodge-rooms');
Route::get('/bahareya-rooms',[App\Http\Controllers\BahareyaRoomsController::class,'index'])->name('bahareya-rooms');
Route::get('/camp-rooms',[App\Http\Controllers\CampRoomsController::class,'index'])->name('camp-rooms');
Route::get('/send-request',[App\Http\Controllers\HomeController::class,'sendRequest'])->name('send.request');
Route::get('/send',[App\Http\Controllers\HomeController::class,'send'])->name('send');
Route::get('/contact-us',[App\Http\Controllers\HomeController::class,'contactUs'])->name('contact-us');



Route::get('/eat_drink-bahareya', function () {
    return view('eat_drink-bahareya');
})->name('eat_drink-bahareya');


Route::get('/eat_drink-camp', function () {
    return view('eat_drink-camp');
})->name('eat_drink-camp');


Route::get('/eat_drink-lodge', function () {
    return view('eat_drink-lodge');
})->name('eat_drink-lodge');



Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
