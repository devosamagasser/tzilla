@extends('layouts.bahareya-app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    @if($data['TzilaBahareya']->banner)
                        <img class="d-block w-100 sliderImg" src="{{asset('storage/'. $data['TzilaBahareya']->banner)}}" alt="Slide" />
                    @else
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/slide-head2.jpg') }}" alt="Slide" />
                    @endif
                    
                </div>
                <div class="slider-text">
                    <p class="slide-title">{!!$data['TzilaBahareya']->title ?? "" !!}</p>
                    <p class="slide-subtitle">{!!$data['TzilaBahareya']->subtitle ?? "" !!}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="pattern-icon mb-4" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center">
                    <p class="dark-blue-text side-subtitle-darkBlue">Discover</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['TzilaBahareya']->body !!}.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="reverse-pattern" />
                </div>
            </div> 
        </div>
        <!-- <div class="d-flex" style="justify-content: center;margin:1rem 0">
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://twitter.com/tzilalodge" class="social-footer" target="_blank"><i class="fas fa-envelope"></i>  {!! $data['TzilaBahareya']->email !!}</a>
            </div>
            <div style="margin:0 0.2rem" ></div>
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://twitter.com/tzilalodge" class="social-footer" target="_blank"><i class="fas fa-phone"></i> {!! $data['TzilaBahareya']->phone_number !!}</a>
            </div>
        </div> -->
        <div class="d-flex" style="justify-content: center;margin:1rem 0">
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.google.com/maps/place/Tzila+Bahariya/@28.3446528,28.8063003,17z/data=!3m1!4b1!4m10!3m9!1s0x1442ad32399eaba9:0x692" class="social-footer" target="_blank"><i class="fa fa-map-marker"></i>  </a>
            </div>
            
     <div style="margin:0 0.2rem"></div>
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="tel:01095708771" class="social-footer" target="_blank"><i class="fas fa-phone"></i> </a>
            </div>
     <div style="margin:0 0.2rem"></div><div style="margin:0 0.2rem"></div>
            
            <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.instagram.com/tzila_bahariya/?hl=en" class="social-footer" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
      <div style="margin:0 0.2rem"></div><div style="margin:0 0.2rem"></div>
    <div style="display: flex;justify-content: center;margin: 0.5rem 0;">
                <a href="https://www.facebook.com/Tzilabahariya" class="social-footer" target="_blank"><i class="fab fa-facebook"></i> </a>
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
                <img src="{{ asset('assets/images/pyramids-collection2.svg') }}" class="pattern-icon mt-5" />
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Rooms</span></p>
                    <p class="medium-blue-text">
                        {!! $data['TzilaBahareya']->room_title !!}
                    </p>
                    <a href="{{ route('bahareya-rooms') }}"><button class="side-blue-btn my-3 animated-btn">
                        Explore<span class="animated-arrow">&#8594;</span>
                        </button></a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaBahareya']->room_image) }}" class="side-img w-100">
                </div>
            </div>
        </div>

        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Service & Facility</span></p>
                    <p class="medium-blue-text"> {!! $data['TzilaBahareya']->service_title !!}</p>

                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaBahareya']->service_image) }}" class="side-img w-100">
                </div>
                <div class="col-md-6 desktop-side">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Service & Facility</span></p>
                    <p class="medium-blue-text"> {!! $data['TzilaBahareya']->service_title !!}</p>

                </div>

            </div>
        </div>



        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Activities</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaBahareya']->activities_title !!}</p>
                    <a href="{{ route('activities-bahareya') }}">
                        <button class="side-blue-btn my-3 animated-btn"> Explore <span
                                class="animated-arrow">&#8594;</span></button>
                    </a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaBahareya']->activities_image) }}" class="side-img w-100" />
                </div>

            </div>
        </div>

        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Dining</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaBahareya']->dining_title !!}</p>
                    <a href="{{ route('eat-drink-bahareya') }}"><button class="side-blue-btn my-3 animated-btn">
                        Explore <span class="animated-arrow">&#8594;</span>
                        </button></a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $data['TzilaBahareya']->dining_image) }}" class="side-img w-100" />
                </div>
                <div class="col-md-6 desktop-side">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                            class="side-title-lightBlue">Dining</span></p>
                    <p class="medium-blue-text">{!! $data['TzilaBahareya']->dining_title !!}</p>
                    <a href="{{ route('eat-drink-bahareya') }}"><button class="side-blue-btn my-3 animated-btn">
                        Explore<span class="animated-arrow">&#8594;</span>
                        </button></a>
                </div>
            </div>
        </div>

    </div>
    @include('layouts.contact')
@endsection
