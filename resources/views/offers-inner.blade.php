@extends('layouts.app')

@section('content')
  <div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg2" src="{{asset('assets/images/offer-inner-head.jpg')}}" alt="Slide">
        </div>
      </div>
    </div>
  </div>
<main>

  <div class="section-space-yaxis-50">
    <div class="container">
     <div class="row my-3 mb-4">
       <div class="col-md-6">
         <p class="side-double-line-gold"><span class="side-title-gold text-part3">{{$data->title}}</span></p>
       </div>
     </div>
      <div class="row">
        <div class="col-md-10">
          <p class="dark-blue-text mid-text mb-0">{{$data->body}}</p>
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
            
            @foreach ($related as $item)
                
            <a href="{{route('events')}}">
              <figure>
                <img src="{{asset('storage/'.$item->image)}}" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">{{$item->title}}</p>
                  <p>{{$item->body}}</p>
                </figcaption>
              </figure>
            </a>
            @endforeach
           
            
          </div>
        </div>
      </div>

    </div>
  </div>


</main> 
@endsection