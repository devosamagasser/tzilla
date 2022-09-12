@extends('layouts.app')

@section('content')
  <div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg2" src="assets/images/offer-inner-head.jpg" alt="Slide">
        </div>
      </div>
    </div>
  </div>
<main>

  <div class="section-space-yaxis-50">
    <div class="container">
     <div class="row my-3 mb-4">
       <div class="col-md-6">
         <p class="side-double-line-gold"><span class="side-title-gold text-part3">Nulla Eleifend Pulvinar Purus Molestie Euismod In Non?</span></p>
       </div>
     </div>
      <div class="row">
        <div class="col-md-10">
          <p class="dark-blue-text mid-text mb-0">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet.</p>
          <p class="dark-blue-text mid-text">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea</p>
          <ol class="dark-blue-text mid-text">
            <li>Dolore magna aliquyam erat, sed diam voluptua</li>
            <li>At vero eos et accusam et justo duo dolores et ea rebum.</li>
            <li>Stet clita kasd gubergren, no sea takimata sanctus</li>
            <li>Justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem<br/>ipsum dolor sit amet.</li>
          </ol>
        </div>
      </div>
      <div class="row">
        <div class="col-md-5">
          <p class="light-text">Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor</p>
        </div>
      </div>

    </div>
  </div>

<hr/>      
  <div class="section-space-yaxis-50">
    <div class="container">
      <div class="row my-3 mb-4">
       <div class="col-md-6">
         <p class="side-double-line-gold side-subtitle-darkBlue text-part3">Related Events</p>
       </div>
     </div>
      <div class="row">
        <div class="col-md-12">
          <div class="page-grid">
            <a href="{{route('events')}}">
              <figure>
                <img src="assets/images/activity-img1.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Nulla Eleifend Pulvinar Purus, Molestie Euismod In Non</p>
                  <p>Proin ex ipsum, facilisis id tincidunt sed, vulputate in lacus. Donec pharetra faucibus leo, vitae vestibulum leo scelerisque</p>
                </figcaption>
              </figure>
            </a>
            
            <a href="{{route('events')}}">
              <figure>
                <img src="assets/images/activity-img2.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Odio Imperdiet Ac. Ut Sit Amet Erat Nec Nibh Rhoncus Varius</p>
                  <p>Proin ex ipsum, facilisis id tincidunt sed, vulputate in lacus. Donec pharetra faucibus leo, vitae vestibulum leo scelerisque</p>
                </figcaption>
              </figure>
            </a>
            
            <a href="{{route('events')}}">
              <figure>
                <img src="assets/images/activity-img3.jpg" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">Erat Felis Sed Neque. Etiam Aliquet</p>
                  <p>Proin ex ipsum, facilisis id tincidunt sed, vulputate in lacus. Donec pharetra faucibus leo, vitae vestibulum leo scelerisque</p>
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