@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" data-ride="carousel" class="carousel slide head-slider">

        <div class="carousel-inner">

            @foreach ($data['banners'] as $key => $item)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <a href="{{ route('tzila-bahareya') }}">
                        <div class="overlay-gradient">
                            <img class="d-block w-100 sliderImg" src="{{asset('storage/'.$item->images) }}" alt="Slide">
                        </div>
                        <div class="slider-text">
                            <p class="slide-title">{{ $item->title }}</p>
                            <p class="slide-subtitle">{{ $item->body }}</p>
                        </div>
                    </a>
                </div>
            @endforeach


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
    <main>
        <div class="container">
            @foreach ($data['home'] as $item)
                <div class="section-space-top-100">
                    <div class="row justify-content-center align-items-center my-3">
                        <div class="col-md-6 mobile-spacing">
                            <p class="side-double-line-gold side-title-darkBlue">{{ $item->title }}
                            </p>
                            <p class="medium-blue-text">{{ $item->body }}</p>
                            <a href="{{ route('tzila-camp') }}"><button class="side-gold-btn my-3 animated-btn">Explore
                                    Now
                                    <span class="animated-arrow">&#8594;</span></button></a>
                        </div>
                        <div class="col-md-6">
                            <img src="{{asset('storage/'.$item->image) }}" class="side-img w-100">
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="section-space-top-100">

            <div class="container">
                <div class="row justify-content-between align-items-center my-5 mx-1">
                    <p class="side-single-line-blue side-subtitle-darkBlue">Our Gallery</p>
                    <a href="{{ route('gallery') }}" class="side-gold-link">See More</a>
                </div>
                <div class="row desktop-side">
                    <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                        @foreach ($data['right_images'] as $image)
                        <img src="{{asset('storage/'.str_ireplace(['[', '"', ';', ']'], '', $image)) }}" class="w-100 shadow-1-strong mb-4 gallery-side1"
                        alt="Boat on Calm Water" />

                        @endforeach
                     
                    </div>

                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <img src="{{asset('storage/'.$data['midd_image']) }}"
                            class="w-100 shadow-1-strong gallery-mid-img" alt="Mountains in the Clouds" />
                    </div>

                    <div class="col-lg-3 mb-4 mb-lg-0">

                        @foreach ($data['lower_images'] as $image)
                            <img src="{{asset('storage/'.str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Waves at Sea" />
                        @endforeach

                    </div>
                </div>
                <div class="row desktop-side">

                    @foreach ($data['lower_images'] as $image)
                        <div class="col-md-3">
                            <img src="{{asset('storage/'.str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                class="w-100 shadow-1-strong  m-0 gallery-side2" alt="Boat on Calm Water" />
                        </div>
                    @endforeach
                </div>
                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/Image-1.png" class="w-100 shadow-1-strong mb-4 gallery-side1"
                                alt="Boat on Calm Water" />

                            <img src="assets/images/Image1.png" class="w-100 shadow-1-strong  mb-4 gallery-side1"
                                alt="Wintry Mountain Landscape" />
                        </div>
                        <div class="col-6">
                            <img src="assets/images/pic.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                            <img src="assets/images/Image3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                            <img src="assets/images/Image-3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="assets/images/nariman-mesharrafa-w2iWGLvs9FI-unsplash.jpg"
                                class="w-100 shadow-1-strong gallery-mid-img" alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-4">
                            <img src="assets/images/GettyImages-182131556_master.png"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />

                            <img src="assets/images/slider2.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6 mb-4">
                            <img src="assets/images/nariman-mesharrafa-P728LSy2GA8-unsplash.jpg"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />
                            <img src="assets/images/3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <div class="section-space-yaxis-100">
            <div class="offers-section d-flex align-items-center">
                <div class="container">
                    <div class="row justify-content-between align-items-center my-5 mx-1">
                        <p class="side-single-line-blue side-subtitle-darkBlue">Take A Look At Our Offers</p>
                        <a href="{{ route('offers') }}" class="side-darkblue-link">See More</a>
                    </div>
                    <div class="row">
                        <div class="owl-carousel owl-theme offers-carousel">
                            <div class="item">
                                <img src="assets/images/Group309.png" class="owl-slide-img">
                                <div class="offer-caption">
                                    <p class="offer-info">Get 10% Off on your first booking</p>
                                    <a href="{{ route('offers-inner') }}" class="caption-link">Book Now</a>
                                </div>
                            </div>
                            <div class="item">
                                <img src="assets/images/Group310.png" class="owl-slide-img">
                                <div class="offer-caption">
                                    <p class="offer-info">It is a long established fact that a</p>
                                    <a href="{{ route('offers-inner') }}" class="caption-link">Book Now</a>
                                </div>
                            </div>
                            <div class="item">
                                <img src="assets/images/Group311.png" class="owl-slide-img">
                                <div class="offer-caption">
                                    <p class="offer-info">Lorem ipsum dolor sit amet,</p>
                                    <a href="{{ route('offers-inner') }}" class="caption-link">Book Now</a>
                                </div>
                            </div>
                            <div class="item">
                                <img src="assets/images/pic2.jpg" class="owl-slide-img">
                                <div class="offer-caption">
                                    <p class="offer-info">Get 10% Off on your first booking</p>
                                    <a href="{{ route('offers-inner') }}" class="caption-link">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-section d-flex align-items-center">
            <div class="container">
                @if (Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="mid-title side-single-line-mid-blue medium-dark-blue-text">Contact Form</p>
                    </div>
                </div>
                <form action="{{ route('contact') }}" method="POST" class="contact-form my-3 mt-5">
                    @csrf
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">First Name</label>
                            <input type="text" class="form-control" required id="fname"
                                placeholder="Enter Your First Name..." name="first_name">
                        </div>
                        <div class="col">
                            <label class="medium-dark-blue-text">Last Name</label>
                            <input type="text" class="form-control" required id="lname"
                                placeholder="Enter Your Last Name..." name="last_name">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">Email Address</label>
                            <input type="email" class="form-control" required id="email"
                                placeholder="Enter Your Email Address..." name="email">
                        </div>
                        <div class="col">
                            <label class="medium-dark-blue-text">Mobile Number</label>
                            <input type="text" class="form-control" required id="mobile"
                                placeholder="Enter Your Mobile Number..." name="mobile">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">Which Tzila?</label>
                            <div class="contact-select">
                                <select data-btn-class="btn-danger btn-block" name="type" required
                                    class="form-control contact-selection-bar" id="destination"
                                    placeholder="Enter Tzila Location">
                                    <option disabled="true" selected="true">Enter Tzila Location</option>
                                    <option>Tzila Bahariya</option>
                                    <option>Tzila Camp</option>
                                    <option>Tzila Lodge</option>
                                </select>
                            </div>

                        </div>
                        <div class="col">
                            <label class="medium-dark-blue-text">Subject</label>
                            <div class="contact-select">
                                <select data-btn-class="btn-danger btn-block" name="subject" required
                                    class="form-control contact-selection-bar" id="destination"
                                    placeholder="Enter Tzila Location">
                                    <option disabled="true" selected="true">Enter Your Subject...</option>
                                    <option>Reservation</option>
                                    <option>Activities</option>
                                    <option>Feedback</option>
                                    <option>Complain</option>
                                    <option>Special Requests & Events</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">What is your inquiry?</label>
                            <textarea class="form-control" rows="5" id="comment" name="massage" required
                                placeholder="Enter Your Paragraph..."></textarea>
                        </div>
                    </div>
                    <div class="row mb-2 my-5">
                        <div class="col text-center">
                            <button class="mid-dark-blue-btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </main>
@endsection
