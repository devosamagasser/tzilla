<div class="contact-section d-flex align-items-center" style="background-image: url({{asset('/assets/images/Layer2.svg')}});">
    <div class="container">
    <div class="row align-items-center">
        <div class="col-md-6 text-center p-4">
            <p class="mid-title medium-dark-blue-text">Stay Connected</p>
            <p class="mid-text medium-dark-blue-text mb-0">Integer ac interdum lacus. Nunc porta semper
                lacus a varius. Pellentesque habitant morbi tristique</p>
        </div>

        <div class="col-md-6">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif
            <form action="{{ route('contact') }}" method="POST" class="contact-form my-3 mt-5">
                @csrf
                <div class="row mb-2">
                    <div class="col">
                        <label class="medium-dark-blue-text">First Name</label>
                        <input type="text" class="form-control" id="fname" placeholder="Enter Your First Name..."
                            name="fname" name="first_name" required>
                    </div>
                    <div class="col">
                        <label class="medium-dark-blue-text">Last Name</label>
                        <input type="text" class="form-control" id="lname" placeholder="Enter Your Last Name..."
                            name="lname" name="last_name" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col">
                        <label class="medium-dark-blue-text">Email Address</label>
                        <input type="email" class="form-control" id="email"
                            placeholder="Enter Your Email Address..." name="email" name="email" required>
                    </div>
                    <div class="col">
                        <label class="medium-dark-blue-text">Mobile Number</label>
                        <input type="text" class="form-control" id="mobile"
                            placeholder="Enter Your Mobile Number..." name="mobile" name="mobile" required>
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
</div>
</div>
