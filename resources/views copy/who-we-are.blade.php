@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('storage/' . $data->banner) }}" alt="Slide">
                </div>
                <div class="middle-slider-text">
                    <p class="slide-title text-center mb-0">Who We Are</p>
                    <p class="mid-title2 text-center mb-0">Tzila;</p>
                    <p class="mid-title2 text-center mb-0">T.Zih.Laa</p>
                    <p class="mid-title side-title-gold text-center">Amazigh-originated word meaning Excellence in beauty.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-12 text-center">
                        <p class="side-title-darkBlue">Get to know <span class="side-title-gold">Us</span></p>
                    </div>
                </div>

                <div class="row my-3">
                    <div class="col-md-10 offset-md-1 text-center">
                        <p class="side-subtitle-darkBlue"></p>
                        <p class="medium-blue-text">{{ $data->know_us }}</p>
                    </div>

                </div>


                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-12 text-center">
                        <p class="side-title-darkBlue">Our <span class="side-title-gold">Story</span></p>
                    </div>
                </div>

                <div class="row my-3">
                    <div class="col-md-10 offset-md-1 text-center">
                        <p class="side-subtitle-darkBlue"></p>
                        <p class="medium-blue-text">{{ $data->Story }}</p>
                    </div>

                </div>
            </div>

        </div>

        <div class="section-space-yaxis-100">
            <div class="container">

                <div class="row">
                    <div class="col-md-6 col-6  mb-lg-0">
                        <img src="{{ asset('storage/' . $data->left_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-side6" alt="Boat" />
                    </div>
                    <div class="col-md-6 col-6 mb-lg-0">
                        <img src="{{ asset('storage/' . $data->right_image) }}"
                            class="w-100 shadow-1-strong  mb-4 gallery-side6" alt="Wintry" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <img src="{{ asset('storage/' . $data->lower_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-mid-img2" alt="Waves" />
                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection
