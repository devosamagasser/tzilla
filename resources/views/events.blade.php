@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg" src="{{asset('assets/images/events-head.jpg')}}" alt="Slide">
        </div>
        <!-- <div class="middle-slider-text">
          <p class="slide-title text-center mb-0">Events</p>
          <p class="slide-subtitle2 side-title-gold text-center">You imagine it, we create it</p>
        </div> -->
        <div class="slider-text">
          <p class="slide-title">You Imagine It</p>
          <p class="side-subtitle">We Create It</p>
        </div>
      </div>
    </div>
  </div>
  
    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="pattern-icon mb-4" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['event']->title !!}.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="reverse-pattern" />
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="section-space-top-100"> -->

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-md-12 text-center">
                <p class="side-subtitle-darkBlue">Our Happy Customers</p>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="reverse-pattern" />
            </div>
        </div>

    </div>
    <div class="owl-carousel owl-theme gallery-carousel">
        @foreach ($data['images'] as $image)
            <div class="item">
                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                    class="w-100 shadow-1-strong gallery-side1" alt="Home Gallery" />
            </div>
        @endforeach
    </div>



    <div class="section-space-yaxis-100">
        <div class="d-flex align-items-center w-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="side-subtitle-darkBlue">Upcoming Events</p>
                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col-md-6 offset-md-3 text-center">
                        <p class="dark-blue-text page-info">Join us in all our upcoming events</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        
                        <div class="owl-carousel owl-theme offers-carousel">
                            @foreach ($data['upcoming_events'] as $item)
                            <div class="item" data-toggle="modal" data-target="#eventModal_{{$item->id}}">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="owl-slide-img">
                                    <div class="activities-caption text-center">
                                        <div class="caption-bar">
                                            <p class="dark-blue-text page-info2 bold-font">{{ $item->title }}</p>
                                            @php
                                                    $from = \Carbon\Carbon::parse($item->from)->format('d M');
                                                    $to = \Carbon\Carbon::parse($item->to)->format('d M');

                                            @endphp
                                            <p class="dark-blue-text">{{ $from }} - {{$to}}</p>
                                        
                                        <a ><button class="side-gold-btn">More Details</button></a>
                                        </div>
                                       
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @foreach ($data['upcoming_events'] as $item)
                    <div class="modal fade" id="eventModal_{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-card">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">X</span>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="modal-content-info">
                                        <p class="slide-title">{{ $item->title }}</p>
                                    @php
                                                $from = \Carbon\Carbon::parse($item->from)->format('d M');
                                                $to = \Carbon\Carbon::parse($item->to)->format('d M');

                                        @endphp
                                        
                                        <p class="mid-text"> {{ $from }} - {{$to}} </p>
                                    <p class="mid-text">{{ $item->body }}</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
