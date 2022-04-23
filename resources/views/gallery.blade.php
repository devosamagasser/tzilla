@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg" src="assets/images/gallery-head.jpg" alt="Slide">
                </div>
                <div class="middle-slider-text">
                    <p class="slide-title text-center mb-0">Gallery</p>
                    <p class="slide-subtitle2 side-title-gold text-center">Discover more</p>
                </div>
            </div>
        </div>
    </div>

    <main>
        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row desktop-side">
                    <div class="col-lg-4 col-md-12 mb-4">
                        <img src="assets/images/gallery-img1.jpg" class="w-100 shadow-1-strong mb-4 gallery-side7"
                            alt="Gallery Image" />

                        <img src="assets/images/gallery-img2.jpg" class="w-100 shadow-1-strong  gallery-side7"
                            alt="Gallery Image" />
                    </div>

                    <div class="col-lg-4 mb-4">
                        <img src="assets/images/gallery-img4.jpg" class="w-100 shadow-1-strong gallery-side5 mb-4"
                            alt="Gallery Image" />
                        <img src="assets/images/gallery-img5.jpg" class="w-100 shadow-1-strong gallery-side6 mb-4"
                            alt="Gallery Image" />
                        <img src="assets/images/gallery-img6.jpg" class="w-100 shadow-1-strong gallery-side5"
                            alt="Gallery Image" />

                    </div>

                    <div class="col-lg-4 mb-4">
                        <img src="assets/images/gallery-img8.jpg" class="w-100 shadow-1-strong gallery-side5 mb-4"
                            alt="Gallery Image" />
                        <img src="assets/images/gallery-img9.jpg" class="w-100 shadow-1-strong gallery-side6 mb-4"
                            alt="Gallery Image" />
                        <img src="assets/images/gallery-img10.jpg" class="w-100 shadow-1-strong gallery-side5"
                            alt="Gallery Image" />
                    </div>
                </div>
                <div class="row desktop-side">
                    <div class="col-md-4">
                        <img src="assets/images/gallery-img3.jpg" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Boat on Calm Water" />
                    </div>
                    <div class="col-md-4">
                        <img src="assets/images/gallery-img7.jpg" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Boat on Calm Water" />
                    </div>
                    <div class="col-md-4">
                        <img src="assets/images/gallery-img11.jpg" class="w-100 shadow-1-strong m-0 gallery-side5"
                            alt="Boat on Calm Water" />
                    </div>
                </div>


                <div class="mobile-side">
                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/gallery-img1.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Boat on Calm Water" />

                            <img src="assets/images/gallery-img4.jpg" class="w-100 shadow-1-strong  mb-4 gallery-side2"
                                alt="Wintry Mountain Landscape" />
                        </div>
                        <div class="col-6">
                            <img src="assets/images/gallery-img2.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                            <img src="assets/images/gallery-img6.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/gallery-img8.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />

                        </div>
                        <div class="col-6">
                            <img src="assets/images/gallery-img9.jpg" class="w-100 shadow-1-strong  mb-4 gallery-side2"
                                alt="Wintry Mountain Landscape" />

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-4 mb-lg-0">
                            <img src="assets/images/gallery-img5.jpg" class="w-100 shadow-1-strong gallery-mid-img"
                                alt="Mountains in the Clouds" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <img src="assets/images/gallery-img3.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                            <img src="assets/images/gallery-img10.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                        <div class="col-6">
                            <img src="assets/images/gallery-img7.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                            <img src="assets/images/gallery-img11.jpg" class="w-100 shadow-1-strong mb-4 gallery-side2"
                                alt="Waves at Sea" />
                        </div>
                    </div>


                </div>

            </div>

        </div>

    </main>
@endsection
