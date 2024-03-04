@extends('layouts.lodge-app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
       
        @if($data['TzilaLodge']->banner)
            <img class="d-block w-100 sliderImg" src="{{asset('storage/'. $data['TzilaLodge']->banner)}}" alt="Slide" />
        @else
            <img class="d-block w-100 sliderImg" src="{{asset('assets/images/lodge-head.jpg')}}" alt="Slide" />
        @endif
        <div class="slider-text">
          <p class="slide-title">{!!$data['TzilaLodge']->title ?? "" !!}</p>
          <p class="slide-subtitle side-title-green w-75">{!!$data['TzilaLodge']->subtitle ?? "" !!}</p>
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
                <div class="col-md-6 offset-md-3 text-center">
                    <p class="dark-blue-text side-subtitle-darkBlue">Discover</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['TzilaLodge']->body !!}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="reverse-pattern" />
                </div>
            </div>
        </div>
         <!-- <div class="d-flex" style="justify-content: center;margin:1rem 0">
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://twitter.com/tzilalodge" class="social-footer" target="_blank"><i class="fas fa-envelope"></i>{!! $data['TzilaLodge']->email !!}</a>
            </div>
            <div style="margin:0 0.2rem" ></div>
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://twitter.com/tzilalodge" class="social-footer" target="_blank"><i class="fas fa-phone"></i>{!! $data['TzilaLodge']->phone_number !!}</a>
            </div>
        </div> -->
        <div class="d-flex" style="justify-content: center;margin:1rem 0">
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.google.com/maps/place/Tzila+Lodge/@29.394995,30.4947117,17z/data=!3m1!4b1!4m9!3m8!1s0x14595d834998b67f:0x8d0cf566" class="social-footer" target="_blank"><i class="fa fa-map-marker"></i>  </a>
            </div>
            
     <div style="margin:0 0.2rem"></div>
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="tel:1005383653" class="social-footer" target="_blank"><i class="fas fa-phone"></i> </a>
            </div>
     <div style="margin:0 0.2rem"></div><div style="margin:0 0.2rem"></div>
            
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.instagram.com/tzila_lodge/?hl=en" class="social-footer" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
      <div style="margin:0 0.2rem"></div><div style="margin:0 0.2rem"></div>
    <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.facebook.com/TzilaLodge/" class="social-footer" target="_blank"><i class="fab fa-facebook"></i> </a>
            </div>
        </div>
    </div>
    <div class="owl-carousel owl-theme gallery-carousel">
        @foreach ($data['images'] as $item)
            <div class="item">
                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $item)) ?? '' }}" />
            </div>
        @endforeach
    </div>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 text-center">
                <img src="{{asset('assets/images/pyramids-collection2.svg')}}" class="pattern-icon mt-5" />
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-spacing">
                    <p class="side-double-line-green side-title-darkBlue"><span
                            class="side-title-green">Rooms</span></p>
                    <p class="medium-blue-text">{!!$data['TzilaLodge']->rooms_body !!}</p>
                    <a href="{{ route('lodge-rooms') }}"><button class="side-green-btn my-3 animated-btn">Explore
                            <span class="animated-arrow">&#8594;</span></button></a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaLodge']->rooms_image) }}" class="side-img w-100">
                </div>
            </div>
        </div>

        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-green side-title-darkBlue"><span class="side-title-green">Service
                            & Facility</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaLodge']->service_body !!}</p>

                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaLodge']->service_image) }}" class="side-img w-100">
                </div>
                <div class="col-md-6 desktop-side">
                    <p class="side-double-line-green side-title-darkBlue"><span class="side-title-green">Service
                            & Facility</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaLodge']->service_body !!}</p>

                </div>

            </div>
        </div>

        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6">
                    <p class="side-double-line-green side-title-darkBlue"><span
                            class="side-title-green">Activities</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaLodge']->activities_body !!}</p>
                    <a href="{{ route('activities-lodge') }}"><button class="side-green-btn my-3 animated-btn">Explore <span class="animated-arrow">&#8594;</span></button></a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaLodge']->activities_image) }}" class="side-img w-100">
                </div>
            </div>
        </div>

        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-green side-title-darkBlue"><span
                            class="side-title-green">Dining</span></p>
                    <p class="medium-blue-text">{{ $data['TzilaLodge']->dining_body }}</p>
                    <a href="{{ route('eat-drink-lodge') }}"><button class="side-green-btn my-3 animated-btn">Explore <span class="animated-arrow">&#8594;</span></button></a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaLodge']->dining_image) }}" class="side-img w-100">
                </div>
                <div class="col-md-6 desktop-side">
                    <p class="side-double-line-green side-title-darkBlue"><span
                            class="side-title-green">Dining</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaLodge']->dining_body !!}</p>
                    <a href="{{ route('eat-drink-lodge') }}"><button class="side-green-btn my-3 animated-btn">Explore<span class="animated-arrow">&#8594;</span></button></a>
                </div>

            </div>
        </div>


    </div>
    @include('layouts.contact')
@endsection
