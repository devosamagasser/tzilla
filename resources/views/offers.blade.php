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
                        <p class="dark-blue-text page-info">{!!$data['subTitle']->offers ?? "" !!}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <img src="{{asset('assets/images/pyramids-icon.svg')}}" class="reverse-pattern" />
                    </div>
                </div>
            </div>
        </div>

        <div class="section-space-top-100">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel bahariya-offers">
                            @foreach ($data['bahariya'] as $item)
                                <div class="item" data-toggle="modal" data-target="#offerModal_bahariya_{{$item->id}}">
                                    {{-- <a href="{{ route('offers-inner', $item->id) }}"> --}}
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />
                                            <div class="offer-caption d-flex flex-column">
                                                <p class="light-blue-text" style="height: 45px;">{{ Str::limit($item->body, 60) }}</p>
                                                <button class="side-blue-btn w-75 m-auto">View Offer</button>
                                              
                                            </div>
                                        </figure>
                                    {{-- </a> --}}
                                </div>
                                
                            @endforeach
                        </div>
                    </div>
                </div>
                @foreach ($data['bahariya'] as $item)
                    <div class="modal fade" id="offerModal_bahariya_{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-card">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">X</span>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="modal-content-info">
                                        <p class="slide-title">{{ $item->title }}</p>
                                        <p class="mid-text">{{ $item->body }}</p>
                                        <p class="mid-text">  @if ($item->week_day != null and $item->week_end != null)
                                            <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                {{ $item->week_day }}
                                                L.E/
                                                PP</p>
                                            <p><span class="font-weight-bold">Week End-</span>
                                                {{ $item->week_end }}
                                                L.E/ PP</p>
                                        @else
                                            <p class="mt-auto">{!! $item->note !!}</p>
                                        @endif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="row mt-5 mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-green side-title-darkBlue">Lodge's Offers</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel lodge-offers">
                            @foreach ($data['lodge'] as $item)
                            <div class="item" data-toggle="modal" data-target="#offerModal_lodge_{{$item->id}}">
                                    {{-- <a href="{{ route('offers-inner', $item->id) }}"> --}}
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />
                                            <div class="offer-caption d-flex flex-column">
                                                <p class="green-text" style="height: 45px;">{{ Str::limit($item->body, 60) }}</p>
                                                <button class="side-green-btn w-75 m-auto">View Offer</button>
                                            </div>
                                        </figure>
                                    {{-- </a> --}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @foreach ($data['lodge'] as $item)
                    <div class="modal fade" id="offerModal_lodge_{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-card">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">X</span>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="modal-content-info">
                                        <p class="slide-title">{{ $item->title }}</p>
                                        <p class="mid-text">{{ $item->body }}</p>
                                        <p class="mid-text">  @if ($item->week_day != null and $item->week_end != null)
                                            <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                {{ $item->week_day }}
                                                L.E/
                                                PP</p>
                                            <p><span class="font-weight-bold">Week End-</span>
                                                {{ $item->week_end }}
                                                L.E/ PP</p>
                                        @else
                                            <p class="mt-auto">{!! $item->note !!}</p>
                                        @endif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="row mt-5 mb-4">
                    <div class="col-md-10 offset-md-1">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's Offers</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="owl-carousel owl-theme offers-carousel camp-offers">
                            @foreach ($data['camp'] as $item)
                                <div class="item" data-toggle="modal" data-target="#offerModal_camp_{{$item->id}}">
                                    {{-- <a href="{{ route('offers-inner', $item->id) }}"> --}}
                                        <figure class="text-center">
                                            <p class="slide-title dark-blue-text">{{ $item->title }}</p>
                                            <img src="{{ asset('storage/' . $item->image) }}" class="grid-img"
                                                alt="Saharina Activity" />

                                            <div class="offer-caption d-flex flex-column">
                                                <p class="gold-text" style="height: 45px;">{{ Str::limit($item->body, 60) }}</p>
                                                <button class="side-gold-btn w-75 m-auto">View Offer</button>
                                            </div>
                                        </figure>
                                    {{-- </a> --}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @foreach ($data['camp'] as $item)
                    <div class="modal fade" id="offerModal_camp_{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content modal-card">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">X</span>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="modal-content-info">
                                        <p class="slide-title">{{ $item->title }}</p>
                                        <p class="mid-text">{{ $item->body }}</p>
                                        <p class="mid-text">  @if ($item->week_day != null and $item->week_end != null)
                                            <p class="mb-0 mt-auto"><span class="font-weight-bold">Week Day-</span>
                                                {{ $item->week_day }}
                                                L.E/
                                                PP</p>
                                            <p><span class="font-weight-bold">Week End-</span>
                                                {{ $item->week_end }}
                                                L.E/ PP</p>
                                        @else
                                            <p class="mt-auto">{!! $item->note !!}</p>
                                        @endif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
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
