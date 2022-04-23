@extends('layouts.app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg2" src="assets/images/offer-inner-head.jpg" alt="Slide">
                </div>
            </div>
        </div>
    </div>
    </header>
    <main>
        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p class="side-double-line-blue side-title-darkBlue">Reservation <span
                                class="side-title-lightBlue">Policy</span></p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <p class="graced-title">Deposit</p>
                        <ul class="dark-blue-text page-list">
                            <li>Reservations are considered confirmed only after sending a deposit of the first night.</li>
                            <li>In the absence of the amount, the reservation is to be understood as null.</li>
                            <li>Full payment must be received 7 days prior to arrival.</li>
                        </ul>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <p class="graced-title">Modification</p>
                        <p class="dark-blue-text">According to the chosen rate & availably, a customer can modify their
                            initial reservation without expenses up to 7 days prior to arrival. After this period the
                            reservation is final & non modifiable.</p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <p class="graced-title">Cancelation Policy</p>
                        <p class="dark-blue-text mb-0">Our refund policy is based on the total amount & not on the deposit.
                        </p>
                        <ul class="dark-blue-text page-list">
                            <li>10 days prior to arrival date&#9135;&#9135;&#9135; full refund</li>
                            <li>5 days prior to arrival date&#9135;&#9135;&#9135; 50% refund</li>
                            <li>48 hours prior to arrival date&#9135;&#9135;&#9135; 30% refund</li>
                            <li>24 hours or a No show&#9135;&#9135;&#9135;&#9135;&#9135;&#9135; No refund</li>
                        </ul>

                        <p class="dark-blue-text mb-0">Tzila assumes no responsibility for cancellations or modifications
                            for the following reasons... <i class="fa-solid fa-hyphen"></i><i
                                class="fa-solid fa-vector-circle"></i></p>
                        <ul class="dark-blue-text page-list">
                            <li>Inclement weather.</li>
                            <li>Strikes, wars, riots or governmental actions.</li>
                            <li>Death or illness.</li>
                        </ul>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <p class="graced-title">Check in and check out</p>
                        <p class="dark-blue-text mb-0">Check-in Time 2.00PM</p>
                        <p class="dark-blue-text mb-0">Check-out Time 12.00PM</p>
                        <p class="dark-blue-text mb-0">Early checkin or late checkout is subjected to room availability on
                            the relevant day & must be confirmed with the staff.</p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <p class="graced-title">Know before you go</p>
                        <ul class="dark-blue-text page-list">
                            <li>Minimum check in age is 18.</li>
                            <li>Photo identification is required at check in.</li>
                            <li>Pets are allowed.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection
