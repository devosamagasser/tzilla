<!DOCTYPE html>
<html>

<head>
    <title>Tzila - Reservation Policy</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet" />

    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
</head>

<body>
    <main>
        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-md-4 offset-md-4">
                        <div class="d-flex justify-content-between">
                            <a href="https://m.facebook.com/TzilaLodge/" class="bold-social"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com/tzila_lodge?utm_medium=copy_link" class="bold-social"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="tel:+20-12-7122-6771" class="bold-social"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                @if (Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @endif
                <form action="{{ route('send') }}" method="POST">
                    @csrf
                    <div class="contact-form-bold">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="yellow-text">First Name</label>
                                <input type="text" class="form-control" id="fname" placeholder="" name="first_name"
                                    required />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="yellow-text">Last Name</label>
                                <input type="text" class="form-control" id="lname" placeholder="" name="last_name"
                                    required />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="yellow-text">Email Address *</label>
                                <input type="email" class="form-control" id="email" placeholder="" name="email"
                                    required />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="yellow-text">Which destination are you contacting us about?*</label>
                                <div class="contact-select">
                                    <select data-btn-class="btn-danger btn-block" required
                                        class="form-control contact-selection-bar" id="destination"
                                        placeholder="Enter Tzila Location" name="destination">
                                        <option disabled="true" selected="true"></option>
                                        <option>Tzila Bahariya</option>
                                        <option>Tzila Camp</option>
                                        <option>Tzila Lodge</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="yellow-text">Subject*</label>
                                <div class="contact-select">
                                    <select data-btn-class="btn-danger btn-block" required
                                        class="form-control contact-selection-bar" id="destination"
                                        placeholder="Enter Tzila Location" name="subject">
                                        <option disabled="true" selected="true"></option>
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
                                <label class="yellow-text">Inquiry</label>
                                <textarea class="form-control" rows="5" id="comment" name="inquiry" placeholder=""required></textarea>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-12 text-center">
                                <button class="bold-btn2">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    @include('layouts.footer')

</body>

</html>
