@extends('layouts.app')

@section('content')

    <div id="carouselExampleControls" data-ride="carousel" class="carousel slide head-slider">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <a href="{{route('tzila-bahareya')}}">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/slider1.jpg') }}" alt="Slide">
                    </div>

                </a>
            </div>

            <div class="carousel-item">
                <a href="{{route('tzila-camp')}}">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/camp-head.jpg') }}"
                            alt="Slide">
                    </div>

                </a>
            </div>

            <div class="carousel-item">
                <a href="{{route('tzila-lodge')}}">
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/lodge-head.jpg') }}" alt="Slide">

                </a>
            </div>

        </div>
        <a class="carousel-control-prev gold-arrow" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="slider-arrow" aria-hidden="true">&#x27F5;</span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next gold-arrow" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="slider-arrow" aria-hidden="true">&#x27F6;</span>
            <span class="sr-only">Next</span>
        </a>
    </div>

    <div class="section-space-yaxis-50">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="pattern-icon mb-4" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center">
                    <p class="dark-blue-text side-subtitle-darkBlue">Reconnect With Nature</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center">
                    <p class="dark-blue-text page-info">Etiam facilisis ligula nec velit posuere egestas. Nunc
                        dictum lectus sem, vel dignissim purus luctus quis. Vestibulum et ligula suscipit, hendrerit
                        erat a, ultricies velit. Praesent convallis in lorem nec blandit. Phasellus a porta tellus.
                        Suspendisse sagittis metus enim</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="reverse-pattern" />
                </div>
            </div>
        </div>
    </div>
{{-- 
    @foreach ($data['home'] as $key => $item)
        @if ($key % 2 == 0) --}}
        @if (count($data['home']) == 1)

            <div class="container-fluid mr-0 pr-0">
                <div class="section-space-top-100">
                    <div class="row justify-content-center align-items-center my-3 mr-0">
                        <div class="col-md-5 offset-md-1 mobile-spacing">
                            <p class="side-double-line-blue side-title-darkBlue">Tzila <span
                                    class="side-title-lightBlue">Bahariya</span></p>
                            <p class="medium-blue-text">{!! $data['home'][0]->body ?? "" !!}.</p>
                            <a href="{{route('tzila-bahareya')}}"><button class="side-blue-btn my-3 animated-btn">Explore Now
                                    <span class="animated-arrow">&#8594;</span></button></a>

                        </div>
                        <div class="col-md-5 offset-md-1 pr-md-0 mr-md-0">
                            <img src="{{ asset('storage/' . $data['home'][0]?->image ?? "") }}" class="side-img w-100" />
                        </div>
                    </div>
                </div>
            </div>
            @endif
        {{-- @else --}}
        @if (count($data['home']) == 2)

            <div class="section-space-top-100">
                <div class="container-fluid ml-0 pl-0">

                    <div class="row align-items-center my-3 ml-0">
                        <div class="col-md-6 mobile-side mobile-spacing">
                            <p class="side-double-line-green side-title-darkBlue">Tzila <span
                                    class="side-title-green">Lodge</span>
                            </p>
                            <p class="medium-blue-text">{!! $data['home'][1]?->body ?? "" !!}.</p>
                            <a href="{{route('tzila-lodge')}}"><button class="side-green-btn my-3 animated-btn">Explore Now <span
                                        class="animated-arrow">&#8594;</span></button></a>
                        </div>
                        <div class="col-md-5 offset-md-1 pl-md-0 ml-md-0">
                            <img src="{{ asset('storage/' . $data['home'][1]?->image) }}" class="side-img w-100" />
                        </div>
                        <div class="col-md-5 offset-md-1 desktop-side">
                            <p class="side-double-line-green side-title-darkBlue">Tzila <span
                                    class="side-title-green">Lodge</span>
                            </p>
                            <p class="medium-blue-text">{!! $data['home'][1]?->body  !!}.</p>
                            <a href="{{route('tzila-lodge')}}"><button class="side-green-btn my-3 animated-btn">Explore Now <span
                                        class="animated-arrow">&#8594;</span></button></a>
                        </div>

                    </div>
                </div>
            </div>
            @endif
            @if (count($data['home']) == 3)
                
            <div class="container-fluid mr-0 pr-0">
                <div class="section-space-top-100">
                    <div class="row justify-content-center align-items-center my-3 mr-0">
                        <div class="col-md-5 offset-md-1 mobile-spacing">
                            <p class="side-double-line-gold side-title-darkBlue">Tzila <span class="side-title-gold">Camp</span></p>
                            <p class="medium-blue-text">{!! $data['home'][2]?->body ?? "" !!}.</p>
                            <a href="{{route('tzila-camp')}}"><button class="side-gold-btn my-3 animated-btn">Explore Now <span class="animated-arrow">&#8594;</span></button></a>
                        </div>
                        <div class="col-md-5 offset-md-1 pr-md-0">
                            <img src="{{ asset('storage/' . $data['home'][2]?->image) }}" class="side-img w-100" />
                        </div>
                    </div>
                </div>
                @endif
            
            
              </div>
        {{-- @endif
    @endforeach --}}


    <div class="section-space-top-100">

        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-12 text-center">
                    <p class="side-subtitle-darkBlue">Our Gallery</p>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="reverse-pattern" />
                </div>
            </div>

        </div>
        <div class="owl-carousel owl-theme gallery-carousel">
            @foreach ($data['galleries'] as $image)
                <div class="item">
                    <img src="{{  asset('storage/' . $image->image)}}" />
                </div>
            @endforeach
        </div>


    </div>


    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row mt-4">
                <div class="col-md-12 text-center">
                    <p class="side-subtitle-darkBlue">Offers</p>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/pyramids-icon.svg') }}" class="reverse-pattern" />
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-6 offset-md-3 text-center">
                    <p class="dark-blue-text page-info">Etiam facilisis ligula nec velit posuere egestas. Nunc
                        dictum lectus sem, vel dignissim purus luctus quis. Vestibulum et ligula suscipit.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-10 offset-1">
                    <div class="owl-carousel owl-theme offers-carousel">
                        @foreach ($data['offers'] as $offer)
                            <div class="item">
                                <img src="{{ asset('storage/'.$offer->image) }}" class="owl-slide-img">
                                <div class="offer-caption">
                                    <p class="offer-info dark-blue-text">{{ $offer->title }}</p>
                                    <a href="{{ route('offers-inner',$offer->id) }}" class="caption-link">Book Now &#x27F6;</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- 
    <div class="contact-section d-flex align-items-center">

        @include('layouts.contact')
    </div> --}}
@endsection
