@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="overlay-gradient">
        <img class="d-block w-100 sliderImg" src="{{asset('storage/'.$data->banner)}}" alt="Slide">
      </div>
      <div class="middle-slider-text">
        <div class=" text-center m-auto mb-4">
          <img src="assets/images/saharina-logo.png" alt="Saharina Logo" class="slide-logo mb-4"  />
        </div>
        
        <p class="text-center mt-2">{{$data->body}}</p>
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
            @foreach ($data->bahariyas as $item)
                
            <a href="{{route('activities-bahareya')}}">
              <figure>
                <img src="{{asset('storage/'.$item->image)}}" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">{{$item->title}}</p>
                </figcaption>
              </figure>
            </a>
            @endforeach

            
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
            @foreach ($data->fayoums as $item)
                
            <a href="{{route('activities-bahareya')}}">
              <figure>
                <img src="{{asset('storage/'.$item->image)}}" class="grid-img" alt="Saharina Activity"/>
                <figcaption>
                  <p class="side-title-gold2 mt-4">{{$item->title}}</p>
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