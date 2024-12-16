@extends('layouts.app')

@section('content')
 
<div class="section-space-yaxis-100">
    <div class="section-space-yaxis-100"></div>
      <div class="contact-section d-flex align-items-center">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-12 text-center p-4 mt-md-0 mt-5">
            <p class="mid-title dark-blue-text">Contact Us</p>
          </div>
        </div>
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <form action="{{route('contact')}}" method="POST" class="contact-page-form my-3 mt-md-5" id="contact-form">
            @csrf
            <div class="row mb-2">
              <div class="col-md-6">
                <label class="dark-blue-text">First Name</label>
                <input type="text" class="form-control" id="fname" placeholder=""  required name="first_name"/>
              </div>
              <div class="col-md-6">
                <label class="dark-blue-text">Last Name</label> 
                <input type="text" class="form-control" id="lname" placeholder="" required name="last_name"/>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-6">
                <label class="dark-blue-text">Email Address</label>
                <input type="email" class="form-control" id="email" placeholder="" required name="email"/>
              </div>
              <div class="col-md-6">
                <label class="dark-blue-text">Mobile Number</label>
                <input type="text" class="form-control" id="mobile" placeholder="" required name="mobile"/>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-6">
                <label class="dark-blue-text">Which Tzila?</label>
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
                <label class="dark-blue-text page-info">Subject</label>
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
                <label class="dark-blue-text">What is your inquiry?</label>
                <textarea class="form-control" rows="5" id="comment" name="massage" required placeholder=""></textarea>
              </div>
            </div>
             <div class="row mb-2 my-5">
                <div class="col text-center">
                   <button class="contact-form-btn g-recaptcha" 
                        data-sitekey="6Le6olYqAAAAAFuBeLALkX3i1qOLYqWZe5gUc8v8" data-callback='onSubmit' 
                        data-action='submit'>Submit</button>
                </div>
              </div>
        </form>

         <div class="row align-items-center">
          <div class="col text-center p-4">
            <!-- <img src="{{asset('assets/images/tele-icon.svg')}}" class="pattern-icon mx-3" />
            <img src="{{asset('assets/images/envelope-icon.svg')}}" class="pattern-icon mx-3" /> -->
          </div>
        </div>

        </div>
      </div>
    </div>
  </div>
@endsection