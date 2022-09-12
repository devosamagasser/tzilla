@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="{{ asset('storage/' . $data->banner) }}" alt="Slide">
                </div>
                <div class="slider-text">
                    <p class="slide-title">Tzila Bahariya</p>
                    <p class="slide-subtitle">A resort like no other</p>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Rooms</span></p>
                        <p class="medium-blue-text">
                            {{ $data->room_title }}
                        </p>
                        <a href="{{ route('bahareya-rooms') }}"><button class="side-blue-btn my-3 animated-btn">
                                View Details <span class="animated-arrow">&#8594;</span>
                            </button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('storage/' . $data->room_image) }}" class="side-img w-100">
                    </div>
                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Service & Facility</span></p>
                        <p class="medium-blue-text"> {{ $data->service_title }}</p>

                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('storage/' . $data->service_image) }}" class="side-img w-100">
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Service & Facility</span></p>
                        <p class="medium-blue-text"> {{ $data->service_title }}</p>

                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-spacing">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Activities</span></p>
                        <p class="medium-blue-text">{{ $data->activities_title }}</p>
                        <a href="{{ route('activities-bahareya') }}">
                            <button class="side-blue-btn my-3 animated-btn"> View Details <span
                                    class="animated-arrow">&#8594;</span></button>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('storage/' . $data->activities_image) }}" class="side-img w-100" />
                    </div>

                </div>
            </div>

            <div class="section-space-top-100">
                <div class="row justify-content-center align-items-center my-3">
                    <div class="col-md-6 mobile-side mobile-spacing">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Dining</span></p>
                        <p class="medium-blue-text">{{ $data->dining_title }}</p>
                        <a href="{{ route('eat_drink-bahareya') }}"><button class="side-blue-btn my-3 animated-btn">
                                View Details <span class="animated-arrow">&#8594;</span>
                            </button></a>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('storage/' . $data->dining_image) }}" class="side-img w-100" />
                    </div>
                    <div class="col-md-6 desktop-side">
                        <p class="side-double-line-blue side-title-darkBlue">Bahariya's <span
                                class="side-title-lightBlue">Dining</span></p>
                        <p class="medium-blue-text">{{ $data->dining_title }}</p>
                        <a href="{{ route('eat_drink-bahareya') }}"><button class="side-blue-btn my-3 animated-btn">
                                View Details <span class="animated-arrow">&#8594;</span>
                            </button></a>
                    </div>
                </div>
            </div>

        </div>

        <div class="section-space-yaxis-100">
            <div class="container">

                <div class="row desktop-side">
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="{{ asset('storage/' . $data->first_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-side1" alt="Boat" />
                    </div>
                    <div class="col-md-6  mb-4 mb-lg-0">
                        <img src="{{ asset('storage/' . $data->second_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-side1" alt="Wintry" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-12">
                        <img src="{{ asset('storage/' . $data->big_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-side4" alt="Waves" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $data->right_image) }}"
                            class="w-100 shadow-1-strong mb-4 gallery-side3" alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $data->midd_image) }}"
                            class="w-100 shadow-1-strong m-0 gallery-side3" alt="Boat" />
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $data->left_image) }}"
                            class="w-100 shadow-1-strong m-0 gallery-side3" alt="Boat" />
                    </div>
                </div>

                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="{{ asset('storage/' . $data->first_image) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('storage/' . $data->second_image) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Wintry" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4">
                            <img src="asse{{ asset('storage/' . $data->big_image) }}"
                                class="w-100 shadow-1-strong gallery-mid-img" alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <img src="{{ asset('storage/' . $data->right_image) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('storage/' . $data->midd_image) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <img src="{{ asset('storage/' . $data->left_image) }}"
                                class="w-100 shadow-1-strong mb-4 gallery-side2" alt="Boat on Calm Water" />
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
