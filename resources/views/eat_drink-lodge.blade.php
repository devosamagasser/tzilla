@extends('layouts.lodge-app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/lodge-room-head.jpg') }}" alt="Slide">
                </div>
                <div class="slider-text">
                    <p class="slide-title">{!!$data['subTitle']->lodge_eat_title ?? "" !!}</p>
                    <p class="slide-subtitle side-title-green">{!!$data['subTitle']->lodge_eat ?? "" !!}</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">

                <div class="row my-3">
                    <div class="col-md-10 offset-md-1 text-center">
                        <p class="dark-blue-text mid-text">{!! $data['data']->body !!}</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="section-space-yaxis-100">

            <div class="container">
                <div class="row desktop-side">
                    @foreach ($data['images'] as $item)
                        <div class="col-lg-4 col-md-12 mb-4">
                            <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $item)) ?? '' }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side7" alt="Gallery Image" />
                        </div>
                    @endforeach
                </div>
                <div class="mobile-side">
                    <div class="row">
                        @foreach ($data['images'] as $item)
                            <div class="col-6">
                                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $item)) ?? '' }}"
                                    class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Waves at Sea" />
                            </div>
                        @endforeach

                    </div>


                </div>

            </div>

        </div>

        {{--<div class="view-dining-menu">
            <img src="{{ asset('assets/images/view-img3.png') }}" class="view-section">
            <img src="{{ asset('assets/images/Eat-Drink-Lodge.jpg') }}" class="view-section2">
        </div>--}}


    </main>
@endsection
