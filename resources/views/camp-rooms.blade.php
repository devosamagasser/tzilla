@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('assets/images/camp-room-head.jpg') }}" alt="Slide">
                </div>
                <div class="slider-text">
                    <p class="slide-title">Tzila Camp</p>
                    <p class="slide-subtitle side-title-gold">Embracing Nature</p>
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
                            <div class="col-md-6 mobile-side mobile-spacing">
                                <p class="side-double-line-gold side-title-darkBlue"><span
                                        class="side-title-gold">{{ $item->title }}</span></p>
                                <p class="medium-blue-text mb-0">{!! $item->body !!}.</p>

                                @if ($item->single)
                                <p class="medium-blue-text mb-0">Single Tent&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-gold">{{ $item->single }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                            @endif

                            @if ($item->double)
                                <p class="medium-blue-text mb-0">Double Tent&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-gold">{{ $item->double }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                            @endif
                            @if ($item->triple)
                                <p class="medium-blue-text mb-0">Triple Tent&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-gold">{{ $item->triple }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                            @endif
                            @if ($item->quadruple)
                                <p class="medium-blue-text mb-0">Quadruple Tent&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-gold">{{ $item->quadruple }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                            @endif
                            @if ($item->price)
                                <p class="medium-blue-text mb-0">Price&#160;&#160;&#160;&#160;<span
                                        class="text-part1 side-title-gold">{{ $item->price }} LE</span><span
                                        class="text-part2 dark-blue-text">/night</span></p>
                            @endif

                                        <div class="d-flex justify-content-between w-50 my-3">
                                            @if ($item->sqm)
            
                                                <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                                    {{$item->sqm}} sqm</p>
                                            @endif
            
                                            @if ($item->adults)
            
                                                <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                                    {{$item->adults}} adults</p>
                                            @endif
            
                                            </div>
                                <p class="slide-title gold-text">Ameneties</p>
                                @if ($item->price and $item->double)
                                    
                                <div>
                                    <img src="{{ asset('assets/icons/2.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/9.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/26.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/27.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/25.png') }}" class="inner-icon" />
                                </div>
                                @endif
                                <button class="side-gold-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>
                            <div class="col-md-6">
                                <img src="{{ asset('storage/'.$item->image) }}" class="side-img w-100">
                            </div>
                            
                            <div class="col-md-6 desktop-side">
                                <p class="side-double-line-gold side-title-darkBlue"><span
                                        class="side-title-gold">{{ $item->title }}</span></p>
                                <p class="medium-blue-text mb-0">>{!! $item->body !!}</p>
                                @if ($item->single)
                                    <p class="medium-blue-text mb-0">Single Tent&#160;&#160;&#160;&#160;<span
                                            class="text-part1 side-title-gold">{{ $item->single }} LE</span><span
                                            class="text-part2 dark-blue-text">/night</span></p>
                                @endif

                                @if ($item->double)
                                    <p class="medium-blue-text mb-0">Double Tent&#160;&#160;&#160;&#160;<span
                                            class="text-part1 side-title-gold">{{ $item->double }} LE</span><span
                                            class="text-part2 dark-blue-text">/night</span></p>
                                @endif
                                @if ($item->triple)
                                    <p class="medium-blue-text mb-0">Triple Tent&#160;&#160;&#160;&#160;<span
                                            class="text-part1 side-title-gold">{{ $item->triple }} LE</span><span
                                            class="text-part2 dark-blue-text">/night</span></p>
                                @endif
                                @if ($item->quadruple)
                                    <p class="medium-blue-text mb-0">Quadruple Tent&#160;&#160;&#160;&#160;<span
                                            class="text-part1 side-title-gold">{{ $item->quadruple }} LE</span><span
                                            class="text-part2 dark-blue-text">/night</span></p>
                                @endif
                                @if ($item->price)
                                    <p class="medium-blue-text mb-0">Price&#160;&#160;&#160;&#160;<span
                                            class="text-part1 side-title-gold">{{ $item->price }} LE</span><span
                                            class="text-part2 dark-blue-text">/night</span></p>
                                @endif
                                <div class="d-flex justify-content-between w-50 my-3">
                                @if ($item->sqm)

                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                        {{$item->sqm}} sqm</p>
                                @endif

                                @if ($item->adults)

                                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                        {{$item->adults}} adults</p>
                                @endif

                                </div>
                                <p class="slide-title gold-text">Ameneties</p>
                                @if ($item->price and $item->double)
                                <div>
                                    <img src="{{ asset('assets/icons/2.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/9.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/26.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/27.png') }}" class="inner-icon mr-3" />
                                    <img src="{{ asset('assets/icons/25.png') }}" class="inner-icon" />
                                </div>
                                @endif
                                <button class="side-gold-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>
                         
                        </div>

                    </div>
                @else
                    <div class="section-space-top-100">
                        <div class="row justify-content-center align-items-center my-3">

                            <div class="col-md-6 mobile-spacing">
                                <p class="side-double-line-gold side-title-darkBlue"><span
                                        class="side-title-gold">{{ $item->title }}</span>
                                </p>
                                <p class="medium-blue-text">{!! $item->body !!}.</p>
                                <div class="d-flex justify-content-between w-50 my-3">
                                    @if ($item->single)
                                        <p class="medium-blue-text mb-0">Single Tent&#160;&#160;&#160;&#160;<span
                                                class="text-part1 side-title-gold">{{ $item->single }} LE</span><span
                                                class="text-part2 dark-blue-text">/night</span></p>
                                    @endif

                                    @if ($item->double)
                                        <p class="medium-blue-text mb-0">Double Tent&#160;&#160;&#160;&#160;<span
                                                class="text-part1 side-title-gold">{{ $item->double }} LE</span><span
                                                class="text-part2 dark-blue-text">/night</span></p>
                                    @endif
                                    @if ($item->triple)
                                        <p class="medium-blue-text mb-0">Triple Tent&#160;&#160;&#160;&#160;<span
                                                class="text-part1 side-title-gold">{{ $item->triple }} LE</span><span
                                                class="text-part2 dark-blue-text">/night</span></p>
                                    @endif
                                    @if ($item->quadruple)
                                        <p class="medium-blue-text mb-0">Quadruple Tent&#160;&#160;&#160;&#160;<span
                                                class="text-part1 side-title-gold">{{ $item->quadruple }} LE</span><span
                                                class="text-part2 dark-blue-text">/night</span></p>
                                    @endif
                                    @if ($item->price)
                                        <p class="medium-blue-text mb-0">Price&#160;&#160;&#160;&#160;<span
                                                class="text-part1 side-title-gold">{{ $item->price }} LE</span><span
                                                class="text-part2 dark-blue-text">/night</span></p>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between w-50 my-3">
                                    @if ($item->sqm)
    
                                        <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                            {{$item->sqm}} sqm</p>
                                    @endif
    
                                    @if ($item->adults)
    
                                        <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                            {{$item->adults}} adults</p>
                                    @endif
    
                                    </div>
                               
                                <button class="side-gold-btn my-3 animated-btn mt-5">Book <span
                                        class="animated-arrow">&#8594;</span></button>
                            </div>

                            <div class="col-md-6">
                                <img src="{{  asset('storage/'.$item->image) }}" class="side-img w-100">
                            </div>

                        </div>
                    </div>
                @endif
            @endforeach


        </div>


    </main>
@endsection
