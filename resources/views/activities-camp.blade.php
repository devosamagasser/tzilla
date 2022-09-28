@extends('layouts.camp-app')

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
        
            @foreach ($data as $key => $item)
                @if ($key % 2 == 0)
                    <div class="container-fluid mr-0 pr-0">
                        <div class="section-space-top-100">
                            <div class="row justify-content-center align-items-center my-3 mr-0">
                                <div class="col-md-5 offset-md-1 mobile-spacing">
                                    <p class="side-double-line-gold side-title-darkBlue">{{ $item->title }}</span></p>
                                    <p class="medium-blue-text">
                                        {!! $item->body !!}
                                    </p>
                                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>

                                </div>
                                <div class="col-md-5 offset-md-1 pr-md-0 mr-md-0">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="container-fluid ml-0 pl-0">
                        @if(count($data)==$key+1)
                        <div class="section-space-yaxis-100">
                        @else
                        <div class="section-space-top-100">
                        @endif
                            <div class="row align-items-center my-3 ml-0">
                                <div class="col-md-6 mobile-side mobile-spacing">
                                    <p class="side-double-line-gold side-title-darkBlue">{{$item->title}}</p>
                                    <p class="medium-blue-text">{!!$item->body!!}</p>
                                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                                </div>
                                <div class="col-md-5 offset-md-1 pl-md-0 ml-md-0">
                                    <img src="{{ asset('storage/'.$item->image) }}" class="side-img w-100">
                                </div>
                                <div class="col-md-5 offset-md-1 desktop-side">
                                <p class="side-double-line-gold side-title-darkBlue">{{$item->title}}</p>
                                <p class="medium-blue-text">{!!$item->body!!}</p>
                                <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>

                                </div>

                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

        
    </main>
@endsection
