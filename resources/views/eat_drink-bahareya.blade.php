@extends('layouts.app')

@section('content')
  <div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg" src="{{asset('assets/images/bahareya-room-head.jpg')}}" alt="Slide">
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

      <div class="row my-3">
        <div class="col-md-10 offset-md-1 text-center">
          <p class="dark-blue-text mid-text">At Tzila Bahariya, you'll taste one-of-a-kind flavors only found in the Oasis. Undergo a redefined culinary experience prepared by locals, with local ingredients, techniques, and equipment. Our signature sakuti, bughleya, mbakbaka, and maklouba are prepared in front of you in our unique clay ovens. Never heard of these dishes before? Well that's just how authentic they are!</p>
        </div>
        
      </div>
    </div>
   </div>

    <div class="section-space-yaxis-100">

    <div class="container">
      <div class="row desktop-side">
        <div class="col-lg-4 col-md-12 mb-4">
          <img
            src="{{asset('assets/images/eat_drink-1.jpg')}}"
            class="w-100 shadow-1-strong mb-4 gallery-side7"
            alt="Gallery Image"
          />

          <img
            src="{{asset('assets/images/eat_drink-2.jpg')}}"
            class="w-100 shadow-1-strong  gallery-side7"
            alt="Gallery Image"
          />
        </div>

        <div class="col-lg-4 mb-4">
          <img
            src="{{asset('assets/images/eat_drink-3.jpg')}}"
            class="w-100 shadow-1-strong gallery-side5 mb-4"
            alt="Gallery Image"
          />
          <img
            src="{{asset('assets/images/eat_drink-4.jpg')}}"
            class="w-100 shadow-1-strong gallery-side6 mb-4"
            alt="Gallery Image"
          />
          <img
            src="{{asset('assets/images/eat_drink-5.jpg')}}"
            class="w-100 shadow-1-strong gallery-side5"
            alt="Gallery Image"
          />

        </div>

        <div class="col-lg-4 mb-4">
          <img
            src="{{asset('assets/images/eat_drink-6.jpg')}}"
            class="w-100 shadow-1-strong gallery-side5 mb-4"
            alt="Gallery Image"
          />
          <img
            src="{{asset('assets/images/eat_drink-7.jpg')}}"
            class="w-100 shadow-1-strong gallery-side6 mb-4"
            alt="Gallery Image"
          />
          <img
            src="{{asset('assets/images/eat_drink-8.jpg')}}"
            class="w-100 shadow-1-strong gallery-side5"
            alt="Gallery Image"
          />
        </div>
      </div>
      <div class="row desktop-side">
        <div class="col-md-4">
           <img
              src="{{asset('assets/images/eat_drink-9.jpg')}}"
              class="w-100 shadow-1-strong m-0 gallery-side5"
              alt="Boat on Calm Water"
            />
        </div>
        <div class="col-md-4">
          <img
              src="{{asset('assets/images/eat_drink-10.jpg')}}"
              class="w-100 shadow-1-strong m-0 gallery-side5"
              alt="Boat on Calm Water"
            />
        </div>
        <div class="col-md-4">
          <img
                src="{{asset('assets/images/eat_drink-11.jpg')}}"
                class="w-100 shadow-1-strong m-0 gallery-side5"
                alt="Boat on Calm Water"
              />
        </div>
      </div>


      <div class="mobile-side">
        <div class="row">
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-1.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Boat on Calm Water"
            />

            <img
              src="{{asset('assets/images/eat_drink-2.jpg')}}"
              class="w-100 shadow-1-strong  mb-4 gallery-side2"
              alt="Wintry Mountain Landscape"
            />
          </div>
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-3.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
            <img
              src="{{asset('assets/images/eat_drink-4.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
          </div>
        </div>
        <div class="row">
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-5.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />

          </div>
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-6.jpg')}}"
              class="w-100 shadow-1-strong  mb-4 gallery-side2"
              alt="Wintry Mountain Landscape"
            />
            
          </div>
        </div>

        <div class="row">
          <div class="col-12 mb-4 mb-lg-0">
            <img
              src="{{asset('assets/images/eat_drink-7.jpg')}}"
              class="w-100 shadow-1-strong gallery-mid-img2"
              alt="Mountains in the Clouds"
            />
          </div>    
        </div>

        <div class="row">
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-8.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
            <img
              src="{{asset('assets/images/eat_drink-9.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
          </div>
          <div class="col-6">
            <img
              src="{{asset('assets/images/eat_drink-10.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
            <img
              src="{{asset('assets/images/eat_drink-11.jpg')}}"
              class="w-100 shadow-1-strong mb-4 gallery-side2"
              alt="Waves at Sea"
            />
          </div>
        </div>

      </div>


    </div>

  </div>

 
  <div class="view-dining-menu">
    <img src="{{asset('assets/images/view-img.png"  class="view-section"/>
    <img src="{{asset('assets/images/Eat-Drink-Bahareya.jpg')}}" class="view-section2">
  </div>


</main>
@endsection