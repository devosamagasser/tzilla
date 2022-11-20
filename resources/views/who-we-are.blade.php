@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    @if ($data['WhoWeAre']->banner)
                    <img class="d-block w-100 sliderImg" src="{{ asset('storage/'.$data['WhoWeAre']->banner) }}" alt="Slide">
                    @else
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/who-we-are-head.jpg') }}" alt="Slide">
                        
                    @endif
                </div>
                <!-- <div class="middle-slider-text">
              <p class="slide-title text-center mb-0">Who We Are</p>
              <p class="mid-title2 text-center mb-0">Tzila;</p>
              <p class="mid-title2 text-center mb-0">T.Zih.Laa</p>
              <p class="mid-title side-title-gold text-center">Amazigh-originated word meaning Excellence in beauty.</p>
            </div> -->
                <div class="slider-text">
                    <p class="slide-title">Know</p>
                    <p class="side-subtitle">How It All Began</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-space-top-100">
            <div class="row my-3">
                <div class="col-md-6 offset-md-3 text-center">
                    <div class="page-card py-5 px-4">
                        <p class="white-text side-subtitle">Tzila</p>
                        <p class="white-text side-subtitle">T.Zih.Laa</p>
                        <p class="gold-text side-subtitle">Amazigh-originated word meaning excellence in beauty</p>
                    </div>
                    <!-- <p class="side-title-darkBlue">Get to know <span class="side-title-gold">Us</span></p> -->
                </div>
            </div>
            <div class="section-space-top-30"></div>
            <div class="row justify-content-center align-items-center ">
                <div class="col-md-12 text-center">
                    <p class="side-title-darkBlue mb-0">Get To Know Us</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 offset-md-1 text-center">
                    <p class="side-subtitle-darkBlue"></p>
                    <p class="medium-blue-text">{!! $data['WhoWeAre']->know_us !!}.</p>
                </div>

            </div>

            <div class="section-space-yaxis-50">
                <div class="container">


                    <div class="row">
                        <div class="col-md-6 col-6 mb-lg-0">
                            @if ($data['top'][0])
                                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['top'][0])) ?? '' }}"
                                    class="w-100  shadow-1-strong mb-4 gallery-side8" alt="Boat" />
                            @endif
                            @if (count($data['top']) == 2 or count($data['top']) > 2)
                                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['top'][1])) ?? '' }}"
                                    class="w-100 shadow-1-strong gallery-side8" alt="Wintry" />
                            @endif
                        </div>
                        @if (count($data['top']) == 3 or count($data['top']) > 3)
                            <div class="col-md-6 col-6 mb-lg-0">
                                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['top'][2])) ?? '' }}"
                                    class="w-100 h-100 shadow-1-strong gallery-side8" alt="Waves" />
                            </div>
                        @endif

                    </div>
                </div>
            </div>


            <div class="row justify-content-center align-items-center">
                <div class="col-md-12 text-center">
                    <p class="side-title-darkBlue">Our Story</p>
                </div>
            </div>

            <div class="row my-3">
                <div class="col-md-10 offset-md-1 text-center">
                    <p class="side-subtitle-darkBlue"></p>
                    <p class="medium-blue-text">{{ $data['WhoWeAre']->story }}.</p>
                </div>

            </div>
        </div>

    </div>

    <div class="section-space-yaxis-50">
        <div class="container">

            <div class="row">
                @if ($data['down'][0])
                    <div class="col-md-6 col-6 mb-lg-0">
                        <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['down'][0])) ?? '' }}"
                            class="w-100 h-100 shadow-1-strong gallery-side8" alt="Waves" />
                    </div>
                @endif
                <div class="col-md-6 col-6 mb-lg-0">
                    @if (count($data['down']) == 2 or count($data['down']) > 2)
                        <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['down'][1])) ?? '' }}"
                            class="w-100  shadow-1-strong mb-4 gallery-side8" alt="Boat" />
                    @endif
                    @if (count($data['down']) == 3 or count($data['down']) > 3)
                        <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['down'][2])) ?? '' }}"
                            class="w-100 shadow-1-strong gallery-side8" alt="Wintry" />
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
