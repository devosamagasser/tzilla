@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" data-ride="carousel" class="carousel slide head-slider">

        <div class="carousel-inner">

            <div class="carousel-item active">
                <a href="{{ route('tzila-bahareya') }}">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="assets/images/slider1.jpg" alt="Slide">
                    </div>
                    <div class="slider-text">
                        <p class="slide-title">Tzila Bahariya</p>
                        <p class="slide-subtitle">An exquisite Ecofriendly Gateway</p>
                    </div>
                </a>
            </div>

            <div class="carousel-item">
                <a href="{{ route('tzila-camp') }}">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="assets/images/camp-head.jpg" alt="Slide">
                    </div>
                    <div class="slider-text">
                        <p class="slide-title">Tzila Camp</p>
                        <p class="slide-subtitle side-title-gold w-75">Your ultimate glamping experience in the desert
                        </p>
                    </div>
                </a>
            </div>

            <div class="carousel-item">
                <a href="{{ route('tzila-lodge') }}">
                    <img class="d-block w-100 sliderImg" src="assets/images/lodge-head.jpg" alt="Slide">
                    <div class="slider-text">
                        <p class="slide-title">Tzila Lodge</p>
                        <p class="slide-subtitle side-title-green w-75">Your rustic escape in the heart of Fayoum’s
                            Tunis Village
                        </p>
                    </div>
                </a>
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
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-blue side-title-darkBlue">Tzila <span
                                class="side-title-lightBlue">Bahariya</span></p>
                        <p class="medium-blue-text">Located 350km on the Cairo-Bahariya road; Tzila Bahariya originated
                            in 2006
                            under the name of Sands Bahariya Hotel. This exquisite place will introduce you to cities of
                            ancient
                            wonder throughout the Bahariya Oasis while making you feel at home in an ecological
                            paradise.</p>
                        <p class="medium-blue-text">Tzila Bahariya is an ecologically-friendly travel destination with
                            an experience
                            that embraces the local heritage while promoting water conservation, energy efficiency, and
                            the recycling
                            of the resort’s products.</p>
                        <p class="medium-blue-text">Building architecture, interior decoration and land construction
                            are made from
                            indigenous materials that are harmonious with the traditional lifestyle of the breathtaking
                            Western
                            Desert. 36 acres of relaxing greenery and rolling hills, and a water spring that supplies
                            the lodge with
                            underground water filtered by an age old purifying mechanism.</p>
                        <a href="{{ route('tzila-bahareya') }}"><button class="side-blue-btn my-3 animated-btn">Explore Now
                                <span class="animated-arrow">&#8594;</span></button></a>

                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/pic.jpg" class="side-img w-100">
                    </div>
                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-green side-title-darkBlue">Tzila <span
                                class="side-title-green">Lodge</span></p>
                        <p class="medium-blue-text">Pottery schools, shops, arts centers and locally made handicrafts
                            make Tunis
                            Village an intriguing location for anyone. Whether you’re escaping the busy life, looking
                            for something
                            different or simply uncovering the beauty of Fayoum, Tzila Lodge and Restaurant is the ideal
                            base for your
                            locally influenced journey. The fresh air, the non-existent noise and light pollution, the
                            simplicity and
                            friendliness of the locals all make the back to nature experience so surreal. Tzila Lodge,
                            the second
                            oldest building in Tunis Village, was renovated multiple times along its forty-five years.
                            Its
                            architectural structure is designed to follow the ancestral Fayoum method of dome
                            construction whilst
                            meeting the requirements of modern day life thus adding a spice of culture to your stay.</p>
                        <a href="{{ route('tzila-lodge') }}"><button class="side-green-btn my-3 animated-btn">Explore Now
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/pic2.jpg" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-green side-title-darkBlue">Tzila <span
                                class="side-title-green">Lodge</span></p>
                        <p class="medium-blue-text">Pottery schools, shops, arts centers and locally made handicrafts
                            make Tunis
                            Village an intriguing location for anyone. Whether you’re escaping the busy life, looking
                            for something
                            different or simply uncovering the beauty of Fayoum, Tzila Lodge and Restaurant is the ideal
                            base for your
                            locally influenced journey. The fresh air, the non-existent noise and light pollution, the
                            simplicity and
                            friendliness of the locals all make the back to nature experience so surreal. Tzila Lodge,
                            the second
                            oldest building in Tunis Village, was renovated multiple times along its forty-five years.
                            Its
                            architectural structure is designed to follow the ancestral Fayoum method of dome
                            construction whilst
                            meeting the requirements of modern day life thus adding a spice of culture to your stay.</p>
                        <a href="{{ route('tzila-lodge') }}"><button class="side-green-btn my-3 animated-btn">Explore Now
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-gold side-title-darkBlue">Tzila <span class="side-title-gold">Camp</span>
                        </p>
                        <p class="medium-blue-text">For those looking for the ultimate desert experience, Tzila Camp is
                            strategically located in the gorgeous dunes of Monqar Hill in Wadi el Rayan Protecterate.
                            Its quiet and
                            idyllic scenery make this spot the perfect place for those wanting to escape the busy city
                            life, light and
                            noise pollution to embrace nature and simply unwind. Our Camp is equipped to provide you
                            with the utmost
                            comfort through our glamping setup, authentic cuisines, friendly staff and onsite
                            activities.</p>
                        <p class="medium-blue-text">Note- A ticket is required to enter the protectorate. Protecterate
                            tickets
                            purchased separately at the entrance.</p>
                        <a href="{{ route('tzila-camp') }}"><button class="side-gold-btn my-3 animated-btn">Explore Now
                                <span class="animated-arrow">&#8594;</span></button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="assets/images/pic3.jpg" class="side-img w-100">
                    </div>
                </div>
            </div>


        </div>

        <div class="section-space-top-100">

            <div class="container">
                <div class="row justify-content-between align-items-center my-5 mx-1">
                    <p class="side-single-line-blue side-subtitle-darkBlue">Our Gallery</p>
                    <a href="{{ route('gallery') }}" class="side-gold-link">See More</a>
                </div>
                <div class="row desktop-side">
                    <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                        <img src="assets/images/Image-1.png" class="w-100 shadow-1-strong mb-4 gallery-side1"
                            alt="Boat on Calm Water" />

                        <img src="assets/images/Image1.png" class="w-100 shadow-1-strong  mb-4 gallery-side1"
                            alt="Wintry Mountain Landscape" />
                    </div>

                    <div class="col-lg-5 mb-4 mb-lg-0">
                        <img src="assets/images/nariman-mesharrafa-w2iWGLvs9FI-unsplash.jpg"
                            class="w-100 shadow-1-strong gallery-mid-img" alt="Mountains in the Clouds" />
                    </div>

                    <div class="col-lg-3 mb-4 mb-lg-0">
                        <img src="assets/images/pic.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                            alt="Waves at Sea" />
                        <img src="assets/images/Image3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                            alt="Waves at Sea" />
                        <img src="assets/images/Image-3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                            alt="Waves at Sea" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-3">
                        <img src="assets/images/GettyImages-182131556_master.png"
                            class="w-100 shadow-1-strong  m-0 gallery-side2" alt="Boat on Calm Water" />
                    </div>
                    <div class="col-md-3">
                        <img src="assets/images/slider2.png" class="w-100 shadow-1-strong m-0 gallery-side2"
                            alt="Boat on Calm Water" />
                    </div>
                    <div class="col-md-3">
                        <img src="assets/images/nariman-mesharrafa-P728LSy2GA8-unsplash.jpg"
                            class="w-100 shadow-1-strong m-0 gallery-side2" alt="Boat on Calm Water" />
                    </div>
                    <div class="col-md-3">
                        <img src="assets/images/3.png" class="w-100 shadow-1-strong mb-4 gallery-side2"
                            alt="Waves at Sea" />
                    </div>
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
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="mid-title side-single-line-mid-blue medium-dark-blue-text">Contact Form</p>
                    </div>
                </div>
                <form action="/action_page.php" class="contact-form my-3 mt-5">
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">First Name</label>
                            <input type="text" class="form-control" id="fname" placeholder="Enter Your First Name..."
                                name="fname">
                        </div>
                        <div class="col">
                            <label class="medium-dark-blue-text">Last Name</label>
                            <input type="text" class="form-control" id="lname" placeholder="Enter Your Last Name..."
                                name="lname">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter Your Email Address..."
                                name="email">
                        </div>
                        <div class="col">
                            <label class="medium-dark-blue-text">Mobile Number</label>
                            <input type="text" class="form-control" id="mobile" placeholder="Enter Your Mobile Number..."
                                name="mobile">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col">
                            <label class="medium-dark-blue-text">Which Tzila?</label>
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
                            <label class="medium-dark-blue-text">Subject</label>
                            <div class="contact-select">
                                <select data-btn-class="btn-danger btn-block" class="form-control contact-selection-bar"
                                    id="destination" placeholder="Enter Tzila Location">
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
                            <textarea class="form-control" rows="5" id="comment" placeholder="Enter Your Paragraph..."></textarea>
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