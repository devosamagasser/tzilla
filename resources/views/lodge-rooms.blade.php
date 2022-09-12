@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/lodge-room-head.jpg') }}" alt="Slide">
                </div>
                <div class="slider-text">
                    <p class="slide-title">Tzila Lodge</p>
                    <p class="slide-subtitle side-title-green">A rustic escape, in the heart of Fayoum</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">

            @foreach ($data as $key => $item)
                @if ($key % 2 == 0)
                    <div class="section-space-top-100">
                        <div class="row justify-content-center align-items-center my-3">

                            <div class="col-md-6 mobile-spacing">
                                <p class="side-double-line-green side-title-darkBlue"><span
                                        class="side-title-green">{{ $item->title }}</span>
                                </p>
                                <p class="medium-blue-text">{{ $item->body }}.</p>
                                <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green">{{ $item->weeK_day }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green">{{ $item->week_end }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <div class="d-flex justify-content-between w-50 my-3">
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                        {{ $item->sqm }} sqm</p>
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                        {{ $item->adults }} adults</p>
                                </div>
                                <p class="slide-title green-text">Ameneties</p>
                                <div>
                                    <img src="{{ asset('assets/icons/2.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/9.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/5.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/3.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/28.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/8.png') }}" class="inner-icon" />
                                </div>
                                <button class="side-green-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>

                            <div class="col-md-6">
                                <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
                            </div>

                        </div>
                    </div>
                @else
                    <div class="section-space-top-100">
                        <div class="row justify-content-center align-items-center my-3">
                            <div class="col-md-6 mobile-side mobile-spacing">
                                <p class="side-double-line-green side-title-darkBlue">{{ $item->title }}</p>
                                <p class="medium-blue-text">
                                    {{ $item->body }}
                                </p>
                                <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green"> {{ $item->weeK_day }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green"> {{ $item->week_end }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <div class="d-flex justify-content-between w-50 my-3">
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                        {{ $item->sqm }} sqm</p>
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                        {{ $item->adults }} adults</p>
                                </div>
                                <p class="slide-title green-text">Ameneties</p>
                                <div>
                                    <img src="{{ asset('assets/icons/2.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/9.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/5.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/3.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/8.png') }}" class="inner-icon" />
                                </div>
                                <button class="side-green-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>
                            <div class="col-md-6">
                                <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
                            </div>
                            <div class="col-md-6 desktop-side">
                                <p class="side-double-line-green side-title-darkBlue">{{ $item->title }}</p>
                                <p class="medium-blue-text">
                                    {{ $item->body }}
                                </p>
                                <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green"> {{ $item->weeK_day }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-green"> {{ $item->week_end }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                                <div class="d-flex justify-content-between w-50 my-3">
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                        {{ $item->sqm }} sqm</p>
                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                        {{ $item->adults }} adults</p>
                                </div>

                                <p class="slide-title green-text">Ameneties</p>
                                <div>
                                    <img src="{{ asset('assets/icons/2.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/9.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/5.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/3.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/8.png') }}" class="inner-icon" />
                                </div>
                                <button class="side-green-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>

                        </div>
                    </div>
                @endif
            @endforeach

        </div>


    </main>
@endsection
