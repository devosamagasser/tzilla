@extends('layouts.bahareya-app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg"
                        src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['images'][0])) }}"
                        alt="Slide">
                </div>
            </div>
            <div class="slider-text">
                <p class="slide-title">{!! $data['subTitle']->lodge_room_title ?? '' !!}</p>
                <p class="slide-subtitle side-title-green">{!! $data['subTitle']->lodge_room ?? '' !!}</p>
            </div>

            <div class="slider-text">
                <p class="slide-title">{!! $data['subTitle']->bahariya_room_title ?? '' !!}</p>
                <p class="slide-subtitle">{!! $data['subTitle']->bahariya_room ?? '' !!}</p>
            </div>
        </div>
    </div>
    
    <main>
        <div class="container">

            @foreach ($data['BahareyaRoom'] as $key => $item)
                @if ($key % 2 == 0)
                    @if (count($data['BahareyaRoom']) == $key + 1)
                        <div class="section-space-yaxis-100">
                        @else
                            <div class="section-space-top-100">
                    @endif
                    <div class="row justify-content-center align-items-center my-3">
                        <div class="col-md-6 mobile-side mobile-spacing">
                            <p class="side-double-line-blue side-title-darkBlue"><span
                                    class="side-title-lightBlue">{{ $item->title }}</span></p>
                            <p class="medium-blue-text">{!! $item->body !!}</p>
                            <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-lightBlue">{{ $item->week_day }} LE</span><span
                                    class="text-part2 dark-blue-text">/night</span></p>
                            <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-lightBlue">{{ $item->week_end }} LE</span><span
                                    class="text-part2 dark-blue-text">/night</span></p>
                            <p class="slide-title light-blue-text mt-5 mb-0">Ameneties</p>
                            <div>
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach

                            </div>
                            <p class="light-blue-text note-text mb-0">*Extra beds are available upon request for an
                                extra fee
                            </p>
                            <button class="side-blue-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>
                        </div>
                        <div class="col-md-6">
                            <div id="roomSlider1" class="carousel slide room-slider" data-ride="carousel">
                                <div class="carousel-inner">
<<<<<<< HEAD
                                    <div class="carousel-item active">
                                        <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                                    </div>
                                </div>
                                <div class="arrow-row">
                                    <button class="carousel-control-prev" type="button" data-target="#roomSlider1" data-slide="prev">
                                        <img src="{{ asset('assets/images/long-arrow-left.svg') }}" />
                                        <span class="sr-only">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-target="#roomSlider1" data-slide="next">
                                        <img src="{{ asset('assets/images/long-arrow-up.svg') }}"/>
                                        <span class="sr-only">Next</span>
                                    </button>
=======
                                    @php
                                        $data['BahareyaRoom_images'] = explode(',', $item->image);
                                    @endphp
                                    @dd($data['BahareyaRoom_images'])
                                    @foreach ($data['BahareyaRoom_images'] as $key => $image)
                                        <div class="carousel-item{{$key == 0 ? 'active' :""}}">
                                            <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                                class="side-img w-100" />
                                        </div>
                                    @endforeach

>>>>>>> ec9fd7b0d0c5d97c6d9c93ed02fe5f7e346caa1c
                                </div>
                            </div>
                            <!-- <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"> -->
                        </div>
                        <div class="col-md-6 desktop-side">
                            <p class="side-double-line-blue side-title-darkBlue"><span
                                    class="side-title-lightBlue">{{ $item->title }}</span></p>
                            <p class="medium-blue-text">{!! $item->body !!}</p>
                            <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-lightBlue">{{ $item->week_day }} LE</span><span
                                    class="text-part2 dark-blue-text">/night</span></p>
                            <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-lightBlue">{{ $item->week_end }} LE</span><span
                                    class="text-part2 dark-blue-text">/night</span></p>
                            <div class="d-flex justify-content-between w-50 my-3">
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                    {{ $item->sqm }} sqm</p>
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                    {{ $item->adults }} adults</p>
                            </div>
                            <p class="slide-title light-blue-text mt-5 mb-0">Ameneties</p>
                            <div class="mb-4">
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach
                            </div>
                            <p class="light-blue-text note-text mb-0">*Extra beds are available upon request for an
                                extra fee
                            </p>
                            <button class="side-blue-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>

                        </div>

                    </div>
        </div>
    @else
        @if (count($data['BahareyaRoom']) == $key + 1)
            <div class="section-space-yaxis-100">
            @else
                <div class="section-space-top-100">
        @endif
        <div class="row justify-content-center align-items-center my-3">
            <div class="col-md-6 mobile-spacing">
                <p class="side-double-line-blue side-title-darkBlue"><span
                        class="side-title-lightBlue">{{ $item->title }}</span></p>
                <p class="medium-blue-text">{!! $item->body !!}</p>

                <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span
                        class="text-part1 side-title-lightBlue">{{ $item->week_day }} LE</span><span
                        class="text-part2 dark-blue-text">/night</span></p>
                <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span
                        class="text-part1 side-title-lightBlue">{{ $item->week_end }} LE</span><span
                        class="text-part2 dark-blue-text">/night</span></p>
                <div class="d-flex justify-content-between w-50 my-3">
                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                        {{ $item->sqm }} sqm</p>
                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                        {{ $item->adults }} adults</p>
                </div>
                <p class="slide-title light-blue-text mt-5 mb-0">Ameneties</p>
                <div>
                    @foreach (json_decode($item->ameneties, true) as $amenety)
                        <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                    @endforeach
                </div>
                <button class="side-blue-btn my-3 animated-btn mt-5" data-toggle="modal"
                    data-target="#bookRoom-{{ $item->id }}">Book <span class="animated-arrow">&#8594;</span></button>

            </div>
            <div class="col-md-6">
                <!-- <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"> -->
                <div id="roomSlider2" class="carousel slide room-slider" data-ride="carousel">
                    <div class="carousel-inner">
<<<<<<< HEAD
                        <div class="carousel-item active">
                            <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"/>
                        </div>
                    </div>
                    <div class="arrow-row">
                        <button class="carousel-control-prev" type="button" data-target="#roomSlider2" data-slide="prev">
                            <img src="{{ asset('assets/images/long-arrow-left.svg') }}" />
                            <span class="sr-only">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-target="#roomSlider2" data-slide="next">
                            <img src="{{ asset('assets/images/long-arrow-up.svg') }}"/>
                            <span class="sr-only">Next</span>
                        </button>
=======
                        @php
                        $data['BahareyaRoom_images'] = explode(',', $item->image);
                    @endphp
                    @foreach ($data['BahareyaRoom_images'] as $key => $image)
                        <div class="carousel-item{{$key == 0 ? 'active' :""}}">
                            <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                class="side-img w-100" />
                        </div>
                    @endforeach
>>>>>>> ec9fd7b0d0c5d97c6d9c93ed02fe5f7e346caa1c
                    </div>
                </div>
            </div>

        </div>
        </div>
        @endif
        <div class="modal fade" id="bookRoom-{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content form-modal">
                    <div class="modal-body">
                        <form action="{{ route('bahareya-rooms-book', ['id' => $item->id]) }}" method="POST"
                            id="booking_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">X</span>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div class="input-group mr-2 mb-4">
                                        <div class="select calendar-select w-100">
                                            <input class="form-control nav-selection-bar date-input input from"
                                                type="text" required placeholder="Check In - Out" name="from"
                                                id="from" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div class="input-group mr-2 mb-4">
                                        <div class="select calendar-select w-100">
                                            <input class="form-control nav-selection-bar date-input input to"
                                                type="text" required placeholder="Check In - Out" name="to"
                                                required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div
                                        class="number page-counter d-flex justify-content-between align-items-center mb-5">
                                        <label><i class="fas fa-bed"></i> Guests</label>
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <i class="fas fa-male guest-icon"></i>
                                                <span class="mr-2 guest-type">Adult</span>
                                                <div>
                                                    <span class="minus"><i class="fas fa-caret-left"></i></span>
                                                    <input type="text" value="0" name="adults_number" required />
                                                    <span class="plus"><i class="fas fa-caret-right"></i></span>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <i class="fas fa-child guest-icon"></i>
                                                <span class="mr-2 guest-type">Kid</span>
                                                <div>
                                                    <span class="minus"><i class="fas fa-caret-left"></i></span>
                                                    <input type="text" value="0" name="children" required />
                                                    <span class="plus"><i class="fas fa-caret-right"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <button type="submit" class="side-blue-btn2">BOOK</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        </div>


    </main>
@endsection
