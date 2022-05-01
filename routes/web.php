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
Route::get('/events',[App\Http\Controllers\EventController::class,'index'])->name('events');
Route::get('/gallery',[App\Http\Controllers\GalleryController::class,'index'])->name('gallery');
Route::get('/who-we-are',[App\Http\Controllers\WhoWeAreController::class,'index'])->name('who-we-are');
Route::get('/our-impact',[App\Http\Controllers\OurImpactController::class,'index'])->name('our-impact');
Route::get('/offers',[App\Http\Controllers\OfferController::class,'index'])->name('offers');
Route::get('/tzila-bahareya',[App\Http\Controllers\TzilaBahareyaController::class,'index'])->name('tzila-bahareya');
Route::get('/tzila-camp',[App\Http\Controllers\TzilaCampController::class,'index'])->name('tzila-camp');
Route::get('/tzila-lodge',[App\Http\Controllers\TzilaLodgeController::class,'index'])->name('tzila-lodge');
Route::get('/saharina-activities',[App\Http\Controllers\SaharinaActivitiesController::class,'index'])->name('saharina-activities');
Route::get('/activities-bahareya',[App\Http\Controllers\ActivitiesBahareyaController::class,'index'])->name('activities-bahareya');



Route::get('/offers-inner', function () {
    return view('offers-inner');
})->name('offers-inner');

Route::get('/reservation-policy', function () {
    return view('reservation-policy');
})->name('reservation-policy');

Route::get('/bahareya-rooms', function () {
    return view('bahareya-rooms');
})->name('bahareya-rooms');


Route::get('/eat_drink-bahareya', function () {
    return view('eat_drink-bahareya');
})->name('eat_drink-bahareya');

Route::get('/lodge-rooms', function () {
    return view('lodge-rooms');
})->name('lodge-rooms');

Route::get('/activities-lodge', function () {
    return view('activities-lodge');
})->name('activities-lodge');

Route::get('/activities-camp', function () {
    return view('activities-camp');
})->name('activities-camp');

Route::get('/eat_drink-camp', function () {
    return view('eat_drink-camp');
})->name('eat_drink-camp');


Route::get('/eat_drink-lodge', function () {
    return view('eat_drink-lodge');
})->name('eat_drink-lodge');


Route::get('/camp-rooms', function () {
    return view('camp-rooms');
})->name('camp-rooms');



Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
