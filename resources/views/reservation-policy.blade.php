@extends('layouts.policy-app')

@section('content')
    <main>
        <div class="section-space-yaxis-100">
            <div class="section-space-top-100"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="side-title-darkBlue">Reservation Policy</p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                        <p class="graced-title">Deposit</p>
                        <div class="page-card py-5 px-4">

                            <ul class="white-text page-list3">
                                <li>Reservations are considered confirmed only after sending a deposit of the first night.
                                </li>
                                <li>In the absence of the amount, the reservation is to be understood as null.</li>
                                <li>Full payment must be received 7 days prior to arrival.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                        <p class="graced-title">Modification</p>
                        <div class="page-card py-5 px-4">
                            <p class="white-text">According to the chosen rate & availably, a customer can modify their
                                initial reservation without expenses up to 7 days prior to arrival. After this period the
                                reservation is final & non modifiable.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                      <p class="graced-title">Reservations</p>
                      <div class="page-card py-5 px-4">
                        
                        <ul class="white-text page-list3">
                          <li>Reservations & bookings are done through the website.</li>
                          <li>Rooms can be placed on hold for 24 hours during high season.</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                        <p class="graced-title">Cancelation Policy</p>
                        <div class="page-card py-5 px-4">
                            <p class="white-text">Our refund policy is based on the total amount & not on the deposit.</p>

                            <ul class="white-text page-list3">
                                <li>10 days prior to arrival date&#9135;&#9135;&#9135; full refund</li>
                                <li>5 days prior to arrival date&#9135;&#9135;&#9135; 50% refund</li>
                                <li>48 hours prior to arrival date&#9135;&#9135;&#9135; 30% refund</li>
                                <li>24 hours or a No show&#9135;&#9135;&#9135;&#9135;&#9135;&#9135; No refund</li>
                            </ul>

                            <p class="white-text">Tzila assumes no responsibility for cancellations or modifications for the
                                following reasons... <i class="fa-solid fa-hyphen"></i><i
                                    class="fa-solid fa-vector-circle"></i></p>
                            <ul class="white-text page-list3">
                                <li>Inclement weather.</li>
                                <li>Strikes, wars, riots or governmental actions.</li>
                                <li>Death or illness.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                        <p class="graced-title">Check in and check out</p>
                        <div class="page-card py-5 px-4">

                            <p class="white-text mb-0">Check-in Time 2.00PM</p>
                            <p class="white-text mb-0">Check-out Time 12.00PM</p>
                            <p class="white-text mb-0">Early checkin or late checkout is subjected to room availability on
                                the relevant day & must be confirmed with the staff.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8 offset-md-2">
                        <p class="graced-title">Know before you go</p>
                        <div class="page-card py-5 px-4">

                            <ul class="white-text page-list3">
                                <li>Minimum check in age is 18.</li>
                                <li>Photo identification is required at check in.</li>
                                <li>Pets are allowed.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection
