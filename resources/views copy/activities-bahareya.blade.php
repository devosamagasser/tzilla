@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="overlay-gradient">
        <img class="d-block w-100 sliderImg" src="{{asset($data->banner)}}" alt="Slide">
      </div>
      <div class="slider-text">
        <p class="slide-title">Tzila Bahariya</p>
        <p class="slide-subtitle">A resort like no other</p>
      </div>
    </div>
  </div>
</div>
<main>
  <div class="container">
    <div class="section-space-top-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-spacing">
          <p class="side-double-line-blue side-title-darkBlue">Bahariya <span class="side-title-lightBlue">Oasis Tour</span></p>
          <p class="medium-blue-text">{{$data->bahariya_body}}</p>
        </div>
        <div class="col-md-6">
          <img src="{{asset($data->bahariya_image)}}" class="side-img w-100">
        </div>
      </div>
    </div>

    <div class="section-space-top-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-side mobile-spacing">
          <p class="side-double-line-blue side-title-darkBlue">Offroading through <span class="side-title-lightBlue">the Black & White Desert</span></p>
          <p class="medium-blue-text">{{$data->offroading_body}}</p>
     
        </div>
        <div class="col-md-6">
          <img src="{{asset('storage/'.$data->offroading_image)}}" class="side-img w-100">
        </div>
        <div class="col-md-6 desktop-side">
          <p class="side-double-line-blue side-title-darkBlue">Offroading through <span class="side-title-lightBlue">the Black & White Desert</span></p>
          <p class="medium-blue-text">
            {{$data->offroading_body}}
          </p>
         
        </div>
        
      </div>
    </div>

    <div class="section-space-yaxis-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-spacing">
          <p class="side-double-line-blue side-title-darkBlue">Djara <span class="side-title-lightBlue">Cave Exploration</span></p>
          <p class="medium-blue-text">{{$data->djara_body}}</p>
        </div>
        <div class="col-md-6">
          <img src="{{asset($data->djara_image)}}" class="side-img w-100"/>
        </div>
        
      </div>
    </div>

  </div>
</main>
@endsection