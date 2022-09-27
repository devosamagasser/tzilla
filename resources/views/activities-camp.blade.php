@extends('layouts.bahareya-app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg" src="{{asset('assets/images/saharina-head.jpg')}}" alt="Slide">
        </div>
        <div class="middle-slider-text">
          <div class=" text-center m-auto mb-4">
             <img src="{{asset('assets/images/saharina-ball.png')}}" alt="Saharina Logo" class="slide-logo mb-4"  />
          </div>
        </div>
      </div>
    </div>
  </div>
    
    <main>
        <div class="container">
            @foreach ($data as $key => $item)
                @if ($key % 2 == 0)
                    <div class="section-space-top-100">
                        <div class="row justify-content-center align-items-center my-3">
                            <div class="col-md-6 mobile-spacing">
                                <p class="side-double-line-gold side-title-darkBlue">{{ $item->title }}</span></p>
                                <p class="medium-blue-text">
                                    {!! $item->body !!}
                                </p>
                                <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>

                            </div>
                            <div class="col-md-6">
                                <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
                            </div>
                        </div>
                    </div>
                @else
                    <div class="section-space-top-100">
                        <div class="row justify-content-center align-items-center my-3">
                            <div class="col-md-6 mobile-side mobile-spacing">
                                <p class="side-double-line-gold side-title-darkBlue">{{$item->title}}</p>
                                <p class="medium-blue-text">{!!$item->body!!}</p>
                                <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>

                            </div>
                            <div class="col-md-6">
                                <img src="{{ asset('storage/'.$item->image) }}" class="side-img w-100">
                            </div>
                            <div class="col-md-6 desktop-side">
                              <p class="side-double-line-gold side-title-darkBlue">{{$item->title}}</p>
                              <p class="medium-blue-text">{!!$item->body!!}</p>
                              <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>

                            </div>

                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </main>
@endsection
