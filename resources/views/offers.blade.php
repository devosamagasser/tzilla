@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{asset('assets/images/offers-head.jpg')}}" alt="Slide">
                </div>
                <!-- <div class="middle-slider-text">
                          <p class="slide-title text-center mb-0">Offers</p>
                          <p class="slide-subtitle2 side-title-gold text-center">Make the most out of your stay</p>
                        </div> -->
                <div class="slider-text">
                    <p class="slide-title">Make</p>
                    <p class="side-subtitle">The Most Out Of Your Stay</p>
                </div>

            </div>
        </div>
    </div>
    <main>
        <div class="section-space-top-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="pattern-icon mb-4" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1 text-center">
                        <p class="dark-blue-text page-info">Maecenas interdum lorem eleifend orci aliquam mollis. Aliquam
                            non rhoncus magna. Suspendisse aliquet tincidunt enim, ut commodo elit feugiat et.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="reverse-pattern" />
                    </div>
                </div>
            </div>
        </div>

        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row mt-5 mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel bahariya-offers">
                            @foreach ($data['bahariya'] as $item)
                                <div class="item">
                                    <a href="{{ route('offers-inner', $item->id) }}">
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />
                                            <div class="offer-caption d-flex flex-column">
                                                <p>{!! $item->body !!}.</p>
                                                @if ($item->week_day != null and $item->week_end != null)
                                                <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                    {{ $item->week_day }}
                                                    L.E/
                                                    PP</p>
                                                <p><span class="font-weight-bold">Week End-</span>
                                                    {{ $item->week_end }}
                                                    L.E/ PP</p>
                                            @else
                                                <p class="mt-auto">{!! $item->note !!}</p>
                                            @endif
                                            </div>
                                        </figure>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row mt-5 mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-green side-title-darkBlue">Lodge's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel lodge-offers">
                            @foreach ($data['lodge'] as $item)
                                <div class="item">
                                    <a href="{{ route('offers-inner', $item->id) }}">
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />
                                            <div class="offer-caption d-flex flex-column">
                                                <p>{!! $item->body !!}.</p>
                                                @if ($item->week_day != null and $item->week_end != null)
                                                    <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                        {{ $item->week_day }}
                                                        L.E/
                                                        PP</p>
                                                    <p><span class="font-weight-bold">Week End-</span>
                                                        {{ $item->week_end }}
                                                        L.E/ PP</p>
                                                @else
                                                    <p class="mt-auto">{!! $item->note !!}</p>
                                                @endif
                                            </div>
                                        </figure>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row mt-5 mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's Offers</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel camp-offers">
                            @foreach ($data['camp'] as $item)
                                <div class="item">
                                    <a href="{{ route('offers-inner', $item->id) }}">
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />

                                            <div class="offer-caption d-flex flex-column">
                                                <p>{!! $item->body !!}.</p>
                                                @if ($item->week_day != null and $item->week_end != null)
                                                    <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                        {{ $item->week_day }}
                                                        L.E/
                                                        PP</p>
                                                    <p><span class="font-weight-bold">Week End-</span>
                                                        {{ $item->week_end }}
                                                        L.E/ PP</p>
                                                @else
                                                    <p class="mt-auto">{!! $item->note !!}</p>
                                                @endif
                                            </div>
                                        </figure>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="section-space-yaxis-50">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="page-title dark-blue-text text-uppercase">We have Something for Everyone</p>
                    </div>
                </div>
            </div>
        </div>


    </main>
@endsection
