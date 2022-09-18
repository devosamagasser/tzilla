{{-- <div class="mobile-view-menu">
    <div class="container-fluid">
        <div class="row justify-content-between align-items-center">
            <div class="mobile-logo">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{asset('assets/images/Hospitality.png" class="tzila-logo" />
                </a>
            </div>
            <div>
                <div class="menu"> <span></span> </div>
                <nav class="mobile-nav" id="mobileNav">
                    <ul class="main">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item dropdown nav-drop">
                            <a class="nav-link " href="#" id="navbarDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Our Facilities <i class="fas fa-chevron-right"></i>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('tzila-bahareya') }}">Tzila Bahariya</a>
                                <a class="dropdown-item" href="{{ route('tzila-lodge') }}">Tzila Lodge</a>
                                <a class="dropdown-item" href="{{ route('tzila-camp') }}">Tzila Camp</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('who-we-are') }}">Our Story</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('our-impact') }}">Our Impact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('offers') }}">Offers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('saharina-activities') }}">Activities</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('events') }}">Events</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('gallery') }}">Gallery</a>
                        </li>
                    </ul>
                    <div>
                        <p class="menu-title">Book A Vacation</p>
                    </div>

                    <div>
                        <div class="input-group">
                            <div class="select location-select w-100">
                                <select data-btn-class="btn-danger btn-block" size="1" name="destination"
                                    class="selectpicker form-control nav-selection-bar pr-3" id="destination"
                                    placeholder="Choose Your Destination" data-width="fit">
                                    <div class="optionList">
                                        <option disabled="true" selected="true">Choose Your Destination</option>
                                        <option>Tzila Bahariya</option>
                                        <option>Tzila Camp</option>
                                        <option>Tzila Lodge</option>
                                    </div>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center my-3 w-100">

                        <div class="input-group w-50 mr-2">
                            <div class="select calendar-select w-100">
                                <input type="text" placeholder="Check In - Out" onfocus="(this.type='date')"
                                    class="form-control nav-selection-bar date-input" name="date"
                                    data-date-format="dd-mm-yyyy">
                            </div>
                        </div>

                        <div class="input-group w-50">
                            <div class="select adults-select w-100">
                                <select class="form-control nav-selection-bar pr-3" name="adultsNum" id="adultsNum"
                                    placeholder="Number of adults">
                                    <option disabled="true" selected="true">Number of adults</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="w-100">
                        <button onclick="booking()" class="mobile-nav-btn w-100 nav-link p-0">Book Now</button>
                    </div>
                </nav>

                <div class="overlay"></div>
            </div>
        </div>
    </div>
</div> --}}

<nav class="navbar navbar-expand-sm navbar-dark fixed-top navi flex-column navi2" id="navbar">

    <div class="navline2 w-100">
        <div class="container align-items-start">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{asset('assets/images/hospitality-logo.svg')}}" class="tzila-logo" />
            </a>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item mb-1">
                    <a class="nav-link mx-5 position-relative" href="#">
                        <button class="nav-btn d-md-block d-none book-btn">Book Now</button>
                        <div class="book-btn-expand">
                            @if (count($errors) > 0)
                            @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">
                                {{$error}}
                            </div>
                            @endforeach
                           
                        @endif
                            <form action="{{ route('booking') }}" method="POST" id="booking_form">
                                @csrf
                                <div class="input-group mb-4">
                                    <div class="select location-select w-100">
                                        <select data-btn-class="btn-danger btn-block" size="1" name="destination"
                                            required class="selectpicker form-control nav-selection-bar pr-3"
                                            id="destination" placeholder="Choose Your Destination" data-width="fit">
                                            <div class="optionList">
                                                <option disabled="true" selected="true">Choose Your Destination
                                                </option>
                                                <option value="tzila_bahariya">Tzila Bahariya</option>
                                                <option value="tzila_camp">Tzila Camp</option>
                                                <option value="tzila_lodge">Tzila Lodge</option>
                                            </div>
                                            @error('destination')
                                                error
                                            @enderror
                                        </select>
                                    </div>
                                </div>
                                <div class="input-group mr-2 mb-4">
                                    <div class="select calendar-select w-100">
                                        {{-- <input type="text" placeholder="Check In - Out" onfocus="(this.type='date')"
                                        class="form-control nav-selection-bar date-input" data-date-format="dd-mm-yyyy"> --}}
                                        <input class="form-control nav-selection-bar date-input input from"
                                            type="text" required placeholder="Check In - Out" name="from"
                                            required />
                                           
                                    </div>
                                </div>
                                <div class="input-group mr-2 mb-4">

                                    <div class="select calendar-select w-100">

                                        <input class="form-control nav-selection-bar date-input input to" type="text"
                                            required placeholder="Check In - Out" name="to" required />
                                    </div>
                                </div>
                                <div class="number page-counter d-flex justify-content-between align-items-center mb-5">
                                    <label><i class="fas fa-bed"></i> Guests</label>
                                    <div>
                                      <div class="mb-2">
                                        <i class="fas fa-male mr-2 guest-icon"></i>
                                        <span class="minus"><i class="fas fa-caret-left"></i></span>
                                        <input type="text" value="0" name="adults_number" required/>
                                        <span class="plus"><i class="fas fa-caret-right"></i></span>
                                      </div>
                                      <div>
                                        <i class="fas fa-child mr-2 guest-icon"></i>
                                        <span class="minus"><i class="fas fa-caret-left"></i></span>
                                        <input type="text" value="0" name="children" required/>
                                        <span class="plus"><i class="fas fa-caret-right"></i></span>
                                      </div>
                                    </div>
                                  </div>

                            
                                <button type="submit" class="side-blue-btn2" id="booking_submit">Submit</button>
                            </form>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <div class="menu">
                        <span></span>
                    </div>
                    <nav class="mobile-nav" id="mobileNav">
                        <img src="{{ asset('assets/images/Hospitality.png') }}" class="tzila-innerLogo" />
                        <ul class="main">
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item dropdown nav-drop">
                                <a class="nav-link" id="navbarDropdown" role="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    Our Facilities <i class="fas fa-chevron-right"></i>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('tzila-bahareya') }}">Tzila Bahariya</a>
                                    <a class="dropdown-item" href="{{ route('tzila-lodge') }}">Tzila Lodge</a>
                                    <a class="dropdown-item" href="{{ route('tzila-camp') }}">Tzila Camp</a>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('who-we-are') }}">Our Story</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('our-impact') }}">Our Impact</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('offers') }}">Offers</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('saharina-activities') }}">Activities</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('events') }}">Events</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('gallery') }}">Gallery</a>
                            </li>
                        </ul>
                        <button class="mobile-nav-btn d-md-none d-block">Book Now</button>


                    </nav>
                    <div class="overlay" id="cboxOverlay"></div>
                    <!-- </a> -->
                </li>

            </ul>

        </div>
    </div>
</nav>
