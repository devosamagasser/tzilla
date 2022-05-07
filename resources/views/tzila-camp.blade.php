@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset($data->banner) }}" alt="Slide">
                </div>
                <div class="slider-text">
                    <p class="slide-title">Tzila Camp</p>
                    <p class="slide-subtitle side-title-gold w-75">Embracing Nature</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span
                                class="side-title-gold">Tents</span></p>
                        <p class="medium-blue-text">{{$data->tents_body}}</p>
                        <a href="{{ route('camp-rooms') }}"><button class="side-gold-btn my-3 animated-btn">View Details
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{asset('storage/'.$data->tents_image) }}" class="side-img w-100">
                    </div>
                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span class="side-title-gold">Service &
                                Facility</span></p>
                        <p class="medium-blue-text">{{$data->Service_body}}</p>
                     
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset($data->service_image) }}" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span class="side-title-gold">Service &
                                Facility</span></p>
                        <p class="medium-blue-text">Tzila Camp aims to provide its guests with the ultimate desert
                            experience throughout their stay, therefore we provide all of the following..</p>
                        <ul class="medium-blue-text">
                            <li>Communal Seating</li>
                            <li>Campfire</li>
                            <li>Bathrooms (6 wooden cubicles)</li>
                            <li>Bird Watching (the mountain that houses these birds is just a short walk away)</li>
                            <li>Sand-boarding (boards are available on site)</li>
                            <li>Pickup from Cairo</li>
                            <li>Free car Parking</li>
                        </ul>
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span
                                class="side-title-gold">Activities</span></p>
                        <p class="medium-blue-text">Fayoum’s rich history, archeological sites, numerous fossilized remains,
                            breath taking scenery & magnificent dunes are just some of many places to visit in the Western
                            Desert. Our partner-ship with Sahrina Adventure Club and their flexibity to taylor adventures
                            will certainly ease your stay.</p>
                        <a href="{{ route('activities-camp') }}"><button class="side-gold-btn my-3 animated-btn">View
                                Details <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset($data->activities_image) }}" class="side-img w-100">
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span
                                class="side-title-gold">Dining</span></p>
                        <p class="medium-blue-text">Tzila Camp's cuisine is meant to make you live the Bedouin vibe to the
                            fullest. We offer a selection of Bedouin and authentic cuisine that are cooked the traditional
                            Fayoum way.</p>
                        <a href="{{ route('eat_drink-camp') }}"><button class="side-gold-btn my-3 animated-btn">View Details
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset($data->dining_image) }}" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-gold side-title-darkBlue">Camp's <span
                                class="side-title-gold">Dining</span></p>
                        <p class="medium-blue-text">Tzila Camp's cuisine is meant to make you live the Bedouin vibe to the
                            fullest. We offer a selection of Bedouin and authentic cuisine that are cooked the traditional
                            Fayoum way.</p>
                        <a href="{{ route('eat_drink-camp') }}"><button class="side-gold-btn my-3 animated-btn">View Details
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>

                </div>
            </div>



        </div>

        <div class="section-space-yaxis-100">
            <div class="container">

                <div class="row desktop-side">
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="{{ asset($data->right_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side1"
                            alt="Boat" />
                    </div>
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="{{ asset($data->left_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side1"
                            alt="Wintry" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-12">
                        <img src="{{ asset($data->big_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side4"
                            alt="Waves" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-4">
                        <img src="{{ asset($data->first_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side3"
                            alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset($data->midd_image) }}" class="w-100 shadow-1-strong m-0 gallery-side3"
                            alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset($data->second_image) }}" class="w-100 shadow-1-strong m-0 gallery-side3"
                            alt="Boat" />
                    </div>
                </div>

                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="{{ asset($data->right_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="{{ asset($data->left_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Wintry" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="{{ asset($data->big_image) }}" class="w-100 shadow-1-strong gallery-mid-img"
                                alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <img src="{{ asset($data->first_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="{{ asset($data->midd_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <img src="{{ asset($data->second_image) }}" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                    </div>

                </div>


            </div>
        </div>

        <div class="contact-section d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="mid-title middle-single-line-gold gold-text">Contact Form</p>
                    </div>
                </div>
                <form action="/action_page.php" class="contact-form my-3 mt-5">
                    <div class="row mb-2">
                        <div class="col">
                            <label class="gold-text">First Name</label>
                            <input type="text" class="form-control" id="email" placeholder="Enter Your First Name..."
                                name="fname" />
                        </div>
                        <div class="col">
                            <label class="gold-text">Last Name</label>
                            <input type="text" class="form-control" placeholder="Enter Your Last Name..." name="lname" />
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="gold-text">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter Your Email Address..."
                                name="email" />
                        </div>
                        <div class="col">
                            <label class="gold-text">Mobile Number</label>
                            <input type="text" class="form-control" placeholder="Enter Your Mobile Number..."
                                name="mobile" />
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="gold-text">Which Tzila?</label>
                            <div class="contact-select">
                                <select data-btn-class="btn-danger btn-block" class="form-control contact-selection-bar"
                                    id="destination" placeholder="Enter Tzila Location">
                                    <option disabled="true" selected="true">Enter Tzila Location</option>
                                    <option>Tzila Bahariya</option>
                                    <option>Tzila Camp</option>
                                    <option>Tzila Lodge</option>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <label class="gold-text">Subject</label>
                            <div class="contact-select">
                                <select data-btn-class="btn-danger btn-block" class="form-control contact-selection-bar"
                                    id="subject" placeholder="Enter Tzila Location">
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
                            <label class="gold-text">What is your inquiry?</label>
                            <textarea class="form-control" rows="5" id="comment" placeholder="Enter Your Paragraph..."></textarea>
                        </div>
                    </div>
                    <div class="row mb-2 my-5">
                        <div class="col text-center">
                            <button class="mid-gold-btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>



    </main>
@endsection
