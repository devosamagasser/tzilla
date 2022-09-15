{{-- <nav class="navbar navbar-expand-sm navbar-dark fixed-top navi flex-column" id="navbar">
    <div class="navline1 w-100" id="navbarline">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('booking') }}" method="POST">
            @csrf
            <div class="container w-100">

                <ul class="navbar-nav justify-content-between my-3 w-100 align-items-center">

                    <div class="col-md-3 col-12">
                        <li class="nav-item mb-1 w-100">
                            <div class="input-group ">
                                <div class="select location-select">
                                    <select data-btn-class="btn-danger btn-block"
                                        class="form-control nav-selection-bar pr-3" id="destination"
                                        placeholder="Choose Your Destination" required name="destination">
                                        <option disabled="true" selected="true">Choose Your Destination</option>
                                        <option value="tzila_bahariya">Tzila Bahariya</option>
                                        <option value="tzila_camp">Tzila Camp</option>
                                        <option value="tzila_lodge">Tzila Lodge</option>
                                    </select>
                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-2 col-12">
                        <li class="nav-item mb-1 w-100">
                            <div class="input-group">
                                <div class="select calendar-select">
                                    <input type="text" required name="date" placeholder="Arrival" value="{{old('date')}}"
                                        onfocus="(this.type='date')" class="form-control nav-selection-bar date-input"
                                        data-date-format="dd-mm-yyyy">
                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-2 col-12">
                        <li class="nav-item mb-1 w-100">
                            <div class="input-group">
                                <div class="select calendar-select">
                                    <input type="text" required name="departure" placeholder="Departure" value="{{old('departure')}}"
                                        onfocus="(this.type='date')" class="form-control nav-selection-bar date-input"
                                        data-date-format="dd-mm-yyyy">
                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-3 col-12">
                        <li class="nav-item mb-1 w-100">
                            <div class="input-group">
                                <div class="select adults-select">
                                    <select class="form-control nav-selection-bar pr-3" required name="adults_number"
                                        id="adultsNum" placeholder="Number of adults">
                                        <option disabled="true" selected="true">Number of adults</option>
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                    </select>
                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-3">
                        <li class="nav-item mb-1">
                            <a class="nav-link p-0" href="#"><button type="submit" class="nav-btn py-2 w-100">Book
                                    Now</button></a>
                        </li>
                    </div>
                </ul>
            </div>
        </form>
    </div>
    <div class="navline2 w-100">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{asset('assets/images/Hospitality.png" class="tzila-logo" />
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon" onclick="openNav()"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown nav-drop">
                        <a class="nav-link " href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Our Facilities <i class="fas fa-chevron-right"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('tzila-bahareya') }}">Tzila Bahariya</a>
                            <div class="dropdown-divider drop-divider"></div>
                            <a class="dropdown-item" href="{{ route('tzila-lodge') }}">Tzila Lodge</a>
                            <div class="dropdown-divider drop-divider"></div>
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

            </div>

        </div>
    </div>
</nav> --}}
