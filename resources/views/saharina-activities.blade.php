@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">


        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    @if ($data['SaharinaActivity']->banner)
                        <img class="d-block w-100 sliderImg"
                             src="{{ asset('storage/' . $data['SaharinaActivity']->banner) }}"
                             alt="Slide">
                    @else
                        <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/saharina-head.jpg') }}"
                             alt="Slide">
                    @endif

                </div>
                <div class="middle-slider-text">
                    <div class=" text-center m-auto mb-4">
                        <img src="{{ asset('assets/images/saharina-ball.png') }}" alt="Saharina Logo"
                             class="slide-logo mb-4"/>
                    </div>

                    <!-- <p class="text-center mt-2">We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you’re one person, a group of friends and family, or a multinational corporation, Saharina will find the perfect itinerary tailored and customized specifically for your needs.</p> -->
                </div>
            </div>
        </div>
    </div>
    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row my-3 mb-4">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/saharina-text-logo.png') }}" class="middle-logo"/>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['subTitle']->bahariya_body !!}</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4 offset-md-4">
                    <div class="d-flex justify-content-between">
                        <a href="https://www.facebook.com/saharinaadventureclub/" target="_blank" class="bold-social"><i
                                    class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/saharina_adventure_club/" target="_blank"
                           class="bold-social"><i
                                    class="fab fa-instagram"></i></a>
                        <a href="https://www.youtube.com/@saharinaadventureclub9214" target="_blank"
                           class="bold-social"><i
                                    class="fab fa-youtube"></i></a>
                        <!-- <a href="{{ $data['subTitle']->facebook }}" class="bold-social"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="{{ $data['subTitle']->instagram }}" class="bold-social"><i
                                class="fab fa-instagram"></i></a>
                        <a href="{{ $data['subTitle']->youtube }}" class="bold-social"><i 
                        class="fab fa-youtube"></i></a> -->
                    </div>
                </div>
            </div>
            <div class="row my-5">
                <div class="col-md-12 text-center">
                    <a href="{{ route('send.request') }}">
                        <button class="bold-btn">Send a Request</button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(\Illuminate\Support\Str::contains($data['SaharinaActivity']->cover, 'mp4'))
        <video class="page-video" id="videoPage" autoplay controls loop>
            <source src="{{ asset('storage/' . $data['SaharinaActivity']->cover) }}" type="video/mp4">
        </video>
    @else
        <img src="{{ asset('storage/' . $data['SaharinaActivity']->cover) }}" class="middle-image"/>
    @endif

    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['SaharinaActivity']->lower_subtitle !!}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="item">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $data['SaharinaActivity']->bahareya) }}" class="owl-slide-img"/>
                        {{-- <p class="event-overimg-text light-blue-text">Tzila Bahariya</p> --}}
                    </div>
                    <div class="activities-caption text-center">
                        <p class="dark-blue-text page-info2 bold-font">Bahariya Oasis</p>
                        <a href="{{ route('activities-bahareya') }}">
                            <button class="side-blue-btn">More
                                Details
                            </button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="item">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $data['SaharinaActivity']->fayoum) }}" class="owl-slide-img"/>
                        {{-- <p class="event-overimg-text green-text">Tzila Lodge</p> --}}
                    </div>
                    <div class="activities-caption text-center">
                        <p class="dark-blue-text page-info2 bold-font">Fayoum</p>
                        <a href="{{ route('activities-lodge') }}">
                            <button class="side-green-btn">More Details</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="item">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $data['SaharinaActivity']->destinations) }}"
                             class="owl-slide-img"/>
                        {{-- <p class="event-overimg-text gold-text">Tzila Camp</p> --}}
                    </div>
                    <div class="activities-caption text-center">
                        <p class="dark-blue-text page-info2 bold-font">Other Destinations</p>
                        <a href="{{ route('activities-camp') }}">
                            <button class="side-gold-btn">More Details</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section-space-yaxis-100">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="side-subtitle-darkBlue mb-5">Who We Worked With</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <img src="{{ asset('storage/' . $data['SaharinaActivity']->worked) }}" class="w-100"/>
                </div>
            </div>
        </div>
    </div>
@endsection
