@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{asset('storage/'.$data->banner)}}" alt="Slide">
                </div>
                <div class="middle-slider-text">
                    <p class="slide-title text-center mb-0">Events</p>
                    <p class="slide-subtitle2 side-title-gold text-center">You imagine it, we create it</p>
                </div>
            </div>
        </div>
    </div>

    <main>

        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-12 text-center">
                        <p class="dark-blue-text mid-title2 mb-0">Whether It Is</p>
                        <p class="side-title-darkBlue">Wedding <span class="side-title-gold dot-shape">&bull;</span> Parties
                            <span class="side-title-gold dot-shape">&bull;</span> Corporate</p>

                    </div>
                </div>

                <div class="row my-3">
                    <div class="col-md-10 offset-md-1 text-center">
                        <p class="dark-blue-text mid-text">
                            {{$data->title}}
                    </div>

                </div>
            </div>

        </div>



        <div class="section-space-yaxis-100">

            <div class="container">
                <div class="row mb-4 desktop-side">
                    <div class="col-md-4">
                        <img src="{{asset('storage/'.$data->right_image)}}" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Tzila Events" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{asset('storage/'.$data->midd_image)}}" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Tzila Events" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{asset('storage/'.$data->left_image)}}" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Tzila Events" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-6 mb-4 mb-lg-0">
                        <img src="{{asset('storage/'.$data->first_image)}}" class="w-100 shadow-1-strong mb-4 gallery-side6" alt="Boat" />
                    </div>
                    <div class="col-md-6 mb-4 mb-lg-0">
                        <img src="{{asset('storage/'.$data->second_image)}}" class="w-100 shadow-1-strong  mb-4 gallery-side6"
                            alt="Wintry" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-12">
                        <img src="{{asset('storage/'.$data->lower_image)}}" class="w-100 shadow-1-strong mb-4 gallery-side1" alt="Waves" />
                    </div>
                </div>

                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="{{asset('storage/'.$data->right_iamge)}}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="{{asset('storage/'.$data->midd_image)}}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="{{asset('storage/'.$data->left_image)}}" class="w-100 shadow-1-strong gallery-mid-img"
                                alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <img src="{{asset('storage/'.$data->first_image)}}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />

                        </div>
                        <div class="col-6">
                            <img src="{{asset('storage/'.$data->second_image)}}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="{{asset('storage/'.$data->lower_image)}}" class="w-100 shadow-1-strong gallery-mid-img"
                                alt="Mountains in the Clouds" />
                        </div>
                    </div>


                </div>
            </div>

        </div>

        <!-- </div> -->

    </main>
@endsection
