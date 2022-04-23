@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="overlay-gradient">
        <img class="d-block w-100 sliderImg" src="assets/images/saharina-head.jpg" alt="Slide">
      </div>
      <div class="middle-slider-text">
        <div class=" text-center m-auto mb-4">
          <img src="assets/images/saharina-logo.png" alt="Saharina Logo" class="slide-logo mb-4"  />
        </div>
        
        <p class="text-center mt-2">We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you’re one person, a group of friends and family, or a multinational corporation, Saharina will find the perfect itinerary tailored and customized specifically for your needs.</p>
      </div>
    </div>
  </div>
</div>
<main>

  <div class="section-space-yaxis-100">
    <div class="container">
      <div class="row my-3 mb-4">
        <div class="col-md-6">
          <p class="side-double-line-blue side-title-darkBlue">Bahariya's Activities</p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="page-grid">
            <a href="{{route('activities-bahareya')}}">
              <figure>
                <img src="assets/images/activity-img1.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Bahariya Oasis Tour</p>
                </figcaption>
              </figure>
            </a>

            <a href="{{route('activities-bahareya')}}">
              <figure>
                <img src="assets/images/activity-img2.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Offroading through the Black & White Desert</p>
                </figcaption>
              </figure>
            </a>
            
            <a href="{{route('activities-bahareya')}}">
              <figure>
                <img src="assets/images/activity-img3.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Djara Cave Exploration</p>
                </figcaption>
              </figure>
            </a>

          </div>
        </div>
      </div>

      <div class="row my-3 mb-4">
        <div class="col-md-6">
          <p class="side-double-line-green side-title-darkBlue">Fayoum Activities</p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="page-grid">

            <a href="{{route('activities-lodge')}}">
              <figure>
                <img src="assets/images/activity-img1.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Tunis Village</p>
                </figcaption>
              </figure>
            </a>
            
            <a href="{{route('activities-lodge')}}">
              <figure>
                <img src="assets/images/activity-img2.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Wadi El Rayan</p>
                </figcaption>
              </figure>
            </a>
            
            <a href="{{route('activities-lodge')}}">
              <figure>
                <img src="assets/images/activity-img3.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">North Lake Qaroun</p>
                </figcaption>
              </figure>
            </a>

            <a href="{{route('activities-lodge')}}">
              <figure>
                <img src="assets/images/activity-img2.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Additional Activities</p>
                </figcaption>
              </figure>
            </a>

          </div>
        </div>
      </div>

    </div>
  </div>


</main>  
@endsection