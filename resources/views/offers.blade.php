@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="assets/images/offers-head.jpg" alt="Slide">
                </div>
                <div class="middle-slider-text">
                    <p class="slide-title text-center mb-0">Offers</p>
                    <p class="slide-subtitle2 side-title-gold text-center">Make the most out of your stay</p>
                </div>
            </div>
        </div>
    </div>
    <main>

        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row my-3 mb-4">
                    <div class="col-md-6">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme offers-carousel bahariya-offers">
                            @foreach ($data['bahariya'] as $itme)
                                <div class="item">
                                    <figure>
                                        <img src="{{asset('storage/'.$itme->image) }}" class="grid-img"
                                            alt="Saharina Activity" />
                                        <figcaption>
                                            <p class="side-title-gold2 mt-4">{{ $itme->title }}</p>
                                            <p>{{ $itme->body }}</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week Day-</span>
                                                {{ $itme->week_day }} L.E/
                                                PP</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week End-</span>
                                                {{ $itme->week_end }} L.E/
                                                PP</p>
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <div class="row my-3 mb-4">
                    <div class="col-md-6">
                        <p class="side-double-line-green side-title-darkBlue">Lodge's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <div class="owl-carousel owl-theme offers-carousel lodge-offers">
                            @foreach ($data['lodge'] as $itme)
                                <div class="item">
                                    <figure>
                                        <img src="{{asset('storage/'.$itme->image) }}" class="grid-img"
                                            alt="Saharina Activity" />
                                        <figcaption>
                                            <p class="side-title-gold2 mt-4">{{ $itme->title }}</p>
                                            <p>{{ $itme->body }}</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week Day-</span>
                                                {{ $itme->week_day }} L.E/
                                                PP</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week End-</span>
                                                {{ $itme->week_end }} L.E/
                                                PP</p>
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row my-3 mb-4">
                    <div class="col-md-6">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <div class="owl-carousel owl-theme offers-carousel camp-offers">
                            @foreach ($data['camp'] as $itme)
                                <div class="item">
                                    <figure>
                                        <img src="{{asset('storage/'.$itme->image) }}" class="grid-img"
                                            alt="Saharina Activity" />
                                        <figcaption>
                                            <p class="side-title-gold2 mt-4">{{ $itme->title }}</p>
                                            <p>{{ $itme->body }}</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week Day-</span>
                                                {{ $itme->week_day }} L.E/
                                                PP</p>
                                            <p class="mb-0"><span class="font-weight-bold">Week End-</span>
                                                {{ $itme->week_end }} L.E/
                                                PP</p>
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </main>
@endsection
