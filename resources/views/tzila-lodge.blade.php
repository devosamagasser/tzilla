@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100 sliderImg" src="assets/images/lodge-head.jpg" alt="Slide">
                <div class="slider-text">
                    <p class="slide-title">Tzila Lodge</p>
                    <p class="slide-subtitle side-title-green w-75">A rustic escape, in the heart of Fayoum</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-green side-title-darkBlue">The Lodge's <span
                                class="side-title-green">Rooms</span></p>
                        <p class="medium-blue-text">Tzila Lodge has eight unique rooms, each designed and beautifully
                            furnished with the element of ancient motifs and traditional techniques reflecting Egypt’s
                            wealth of inspirational culture and heritage. Domes, arches, thick walls, and absence of cement
                            keep the rooms cool during the summer and warm during the cold winters. The rooms’ layout are
                            spread in an Omda style house. Each room has a distinct layout but all offer the same
                            traditional vibe.</p>
                        <a href="{{ route('lodge-rooms') }}"><button class="side-green-btn my-3 animated-btn">View Details
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/l-side1.jpg" class="side-img w-100">
                    </div>
                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-green side-title-darkBlue">Lodge's <span class="side-title-green">Service
                                & Facility</span></p>
                        <p class="medium-blue-text">Tzila Lodge aims to provide its guests with the ultimate village getaway
                            throughout their stay, therefore we provide all of the following..</p>
                        <ul class="medium-blue-text page-list">
                            <li>Swimming Pool</li>
                            <li>Restaurant</li>
                            <li>Rooftop (enjoy a 180° view overlooking Lake Qaroun and Qatrany Mountain</li>
                            <li>Pickup from Cairo</li>
                            <li>Free car Parking (limited amount of cars)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/b-gallery5.jpg" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-green side-title-darkBlue">Lodge's <span class="side-title-green">Service
                                & Facility</span></p>
                        <p class="medium-blue-text">Tzila Lodge aims to provide its guests with the ultimate village getaway
                            throughout their stay, therefore we provide all of the following..</p>
                        <ul class="medium-blue-text">
                            <li>Swimming Pool</li>
                            <li>Restaurant</li>
                            <li>Rooftop (enjoy a 180° view overlooking Lake Qaroun and Qatrany Mountain</li>
                            <li>Pickup from Cairo</li>
                            <li>Free car Parking (limited amount of cars)</li>
                        </ul>
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6">
                        <p class="side-double-line-green side-title-darkBlue">The Lodge's <span
                                class="side-title-green">Activities</span></p>
                        <p class="medium-blue-text">There are many exciting activities beyond the walls of Tzila Lodge.
                            Tunis Village’s own charm of local life, peaceful nature and diverse artistic ambiance provide
                            it with its own unique charm; Fayoum’s rich history, archeological sites, numerous fossilized
                            remains, breath taking scenery & magnificent dunes are just some of many places to visit in the
                            Western Desert. Our partnership with Sahrina Adventure Club and their flexibility to tailor
                            adventures will certainly ease your stay.</p>
                        <a href="{{ route('activities-lodge') }}"><button class="side-green-btn my-3 animated-btn">View
                                Details <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/b-gallery5.jpg" class="side-img w-100">
                    </div>
                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-green side-title-darkBlue">The Lodge's <span
                                class="side-title-green">Dining</span></p>
                        <p class="medium-blue-text">Our Restaurant is equipped with chefs that cook with love. We offer a
                            set menu of a mouthwatering mix of local and western cuisines that will complete your journey of
                            living the full Fayoum Village experience.</p>
                        <a href="{{ route('eat_drink-lodge') }}"><button class="side-green-btn my-3 animated-btn">View
                                Details <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/l-side3.jpg" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-green side-title-darkBlue">The Lodge's <span
                                class="side-title-green">Dining</span></p>
                        <p class="medium-blue-text">Our Restaurant is equipped with chefs that cook with love. We offer a
                            set menu of a mouthwatering mix of local and western cuisines that will complete your journey of
                            living the full Fayoum Village experience.</p>
                        <a href="{{ route('eat_drink-lodge') }}"><button class="side-green-btn my-3 animated-btn">View
                                Details <span class="animated-arrow">&#8594;</span></button></a>
                    </div>

                </div>
            </div>


        </div>

        <div class="section-space-yaxis-100">
            <div class="container">

                <div class="row desktop-side">
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="assets/images/b-gallery1.jpg" class="w-100 shadow-1-strong mb-4 gallery-side1"
                            alt="Boat" />
                    </div>
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="assets/images/b-gallery2.jpg" class="w-100 shadow-1-strong mb-4 gallery-side1"
                            alt="Wintry" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-12">
                        <img src="assets/images/b-gallery3.jpg" class="w-100 shadow-1-strong mb-4 gallery-side4"
                            alt="Waves" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-4">
                        <img src="assets/images/b-gallery4.jpg" class="w-100 shadow-1-strong mb-4 gallery-side3"
                            alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="assets/images/b-gallery5.jpg" class="w-100 shadow-1-strong m-0 gallery-side3"
                            alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="assets/images/b-gallery6.jpg" class="w-100 shadow-1-strong m-0 gallery-side3"
                            alt="Boat" />
                    </div>
                </div>

                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/b-gallery1.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="assets/images/b-gallery2.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Wintry" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="assets/images/b-gallery3.jpg" class="w-100 shadow-1-strong gallery-mid-img"
                                alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/b-gallery5.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="assets/images/b-gallery6.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <img src="assets/images/b-gallery4.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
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
                        <p class="mid-title middle-single-line-green green-text">Contact Form</p>
                    </div>
                </div>
                <form action="/action_page.php" class="contact-form my-3 mt-5">
                    <div class="row mb-2">
                        <div class="col">
                            <label class="green-text">First Name</label>
                            <input type="text" class="form-control" id="email" placeholder="Enter Your First Name..."
                                name="fname" />
                        </div>
                        <div class="col">
                            <label class="green-text">Last Name</label>
                            <input type="text" class="form-control" placeholder="Enter Your Last Name..." name="lname" />
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="green-text">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter Your Email Address..."
                                name="email" />
                        </div>
                        <div class="col">
                            <label class="green-text">Mobile Number</label>
                            <input type="text" class="form-control" placeholder="Enter Your Mobile Number..."
                                name="mobile" />
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="green-text">Which Tzila?</label>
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
                            <label class="green-text">Subject</label>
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
                            <label class="green-text">What is your inquiry?</label>
                            <textarea class="form-control" rows="5" id="comment" placeholder="Enter Your Paragraph..."></textarea>
                        </div>
                    </div>
                    <div class="row mb-2 my-5">
                        <div class="col text-center">
                            <button class="mid-green-btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>



    </main>
@endsection
