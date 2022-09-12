@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{asset('storage/'.$data->banner)}}" alt="Slide">
                </div>
                <div class="middle-slider-text">
                    <p class="slide-title text-center mb-0">Our Impact</p>
                    <p class="slide-subtitle2 side-title-gold text-center">Embracing unique Cultures</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side">
                        <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Community</span>
                        </p>
                        <p class="medium-blue-text">{{$data->first_body}}</p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{asset('storage/'.$data->first_image)}}" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Community</span>
                        </p>
                        <p class="medium-blue-text">{{$data->first_body}}</p>
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">

                    <div class="col-md-6">
                        <p class="side-double-line-gold side-title-darkBlue"><span
                                class="side-title-gold">Sustainability</span></p>
                        <p class="medium-blue-text">"{{$data->first_body}}</p>
                    </div>

                    <div class="col-md-6">
                        <img src="{{asset('storage/'.$data->second_image)}}" class="side-img w-100">
                    </div>

                </div>
            </div>

            <div class="section-space-yaxis-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side">
                        <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Awareness</span>
                        </p>
                        <p class="medium-blue-text">{{$data->third_body}}</p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{asset('storage/'.$data->third_image)}}" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Awareness</span>
                        </p>
                        <p class="medium-blue-text">{{$data->third_body}}</p>
                    </div>

                </div>
            </div>


    </main>
@endsection
