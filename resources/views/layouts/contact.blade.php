<div class="contact-section d-flex align-items-center" style="background-image: url({{asset('/assets/images/Layer2.svg')}});">
    <div class="container">
    <div class="row align-items-center">
        <div class="col-md-6 text-center p-4">
            <p class="mid-title medium-dark-blue-text">Stay Connected</p>
            <p class="mid-text medium-dark-blue-text mb-0">Join our adventure by getting notified with our latest
                updates and events through our newsletter</p>
        </div>

        <div class="col-md-6">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif
            <form action="{{ route('contact') }}" method="POST" class="contact-form my-3 mt-5" id="contact-form">
                @csrf
                <div class="row mb-2">
                    <div class="col">
                        <label class="medium-dark-blue-text">First Name</label>
                        <input type="text" class="form-control" id="fname" placeholder="Enter Your First Name..."
                             name="first_name" required>
                    </div>
                    <div class="col">
                        <label class="medium-dark-blue-text">Last Name</label>
                        <input type="text" class="form-control" id="lname" placeholder="Enter Your Last Name..."
                             name="last_name" required>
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
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label class="medium-dark-blue-text">Which Tzila?</label>
                        <div class="contact-select">
                          <select data-btn-class="btn-danger btn-block" name="type" required class="form-control contact-selection-bar" id="destination" placeholder="Enter Tzila Location">
                            <option disabled="true" selected="true"></option>
                            <option>Tzila Bahariya</option>
                            <option>Tzila Camp</option>
                            <option>Tzila Lodge</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="medium-dark-blue-text page-info">Subject</label>
                        <div class="contact-select">
                          <select data-btn-class="btn-danger btn-block"  name="subject" required class="form-control contact-selection-bar" id="destination" placeholder="Enter Tzila Location">
                            <option disabled="true" selected="true"></option>
                            <option value="Reservation">Reservation</option>
                            <option value="Activities">Activities</option>
                            <option value="Feedback">Feedback</option>
                            <option value="Complain">Complain</option>
                            <option value="Special Requests & Events">Special Requests & Events</option>
                          </select>
                        </div>
                    </div>
            </div>
            <div class="row mb-2">
              <div class="col">
                <label class="medium-dark-blue-text">What is your inquiry?</label>
                <textarea class="form-control" rows="5" id="comment" name="massage" required placeholder=""></textarea>
              </div>
            </div>


                <div class="row mb-2 my-5">
                    <div class="col text-center">
                        <button class="mid-dark-blue-btn g-recaptcha" 
                        data-sitekey="6Le6olYqAAAAAFuBeLALkX3i1qOLYqWZe5gUc8v8" data-callback='onSubmit' 
                        data-action='submit'>Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
