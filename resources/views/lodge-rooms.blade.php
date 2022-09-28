@extends('layouts.lodge-app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/lodge-room-head.jpg') }}" alt="Slide">
                </div>
            </div>

            <div class="carousel-item">
                <a href="tzila-camp.html">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="assets/images/camp-head.jpg" alt="Slide">
                    </div>
                </a>
            </div>

            <div class="carousel-item">
                <a href="tzila-lodge.html">
                    <img class="d-block w-100 sliderImg" src="assets/images/lodge-head.jpg" alt="Slide">
                </a>
            </div>

            <div class="slider-text">
                <p class="slide-title">{!! $data['subTitle']->lodge_room_title ?? '' !!}</p>
                <p class="slide-subtitle side-title-green">{!! $data['subTitle']->lodge_room ?? '' !!}</p>
            </div>
        </div>
        <a class="carousel-control-prev gold-arrow" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="slider-arrow" aria-hidden="true">&#x27F5;</span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next gold-arrow" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="slider-arrow" aria-hidden="true">&#x27F6;</span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    </div>
    <main>
        <div class="container">

            @foreach ($data['LodgeRoom'] as $key => $item)
                @if ($key % 2 == 0)
                    @if (count($data['LodgeRoom']) == $key + 1)
                        <div class="section-space-yaxis-100">
                        @else
                            <div class="section-space-top-100">
                    @endif
                    <div class="row justify-content-center align-items-center my-3">
                        <div class="col-md-6 mobile-side mobile-spacing">
                            <p class="side-double-line-green side-title-darkBlue"><span
                                    class="side-title-green">{{ $item->title }}</span></p>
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
                            <p class="slide-title green-text  mt-5 mb-0">Ameneties</p>
                            <div>
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach

                            </div>

                        </div>
                        <div class="col-md-6">
                            <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
                        </div>
                        <div class="col-md-6 desktop-side">
                            <p class="side-double-line-green side-title-darkBlue"><span
                                    class="side-title-green">{{ $item->title }}</span></p>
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

                            <p class="slide-title green-text  mt-5 mb-0">Ameneties</p>
                            <div>
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach

                            </div>

                        </div>

                    </div>
        </div>
    @else
        @if (count($data['LodgeRoom']) == $key + 1)
            <div class="section-space-yaxis-100">
            @else
                <div class="section-space-top-100">
        @endif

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
                <p class="slide-title green-text mt-5 mb-0">Ameneties</p>
                <div>
                    @foreach (json_decode($item->ameneties, true) as $amenety)
                        <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                    @endforeach

                </div>

            </div>

            <div class="col-md-6">
                <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100">
            </div>

        </div>
        </div>
        @endif
        @endforeach

        </div>


    </main>
@endsection
