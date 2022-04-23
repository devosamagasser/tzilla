@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="overlay-gradient">
        <img class="d-block w-100 sliderImg" src="assets/images/bahareya-room-head.jpg" alt="Slide">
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
        <div class="col-md-6 mobile-side mobile-spacing">
          <p class="side-double-line-blue side-title-darkBlue"><span class="side-title-lightBlue">Standards Rooms</span></p>
          <p class="medium-blue-text">Our Standard rooms offer the rustic lifestyle of the Bahariya Oasis in a convenient yet cozy environment for travelers.</p>
          <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1200 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1400 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title light-blue-text">Ameneties</p>
          <div>
            <img src="assets/icons/2.png" class="inner-icon mr-3"/>
            <img src="assets/icons/9.png" class="inner-icon mr-3"/>
            <img src="assets/icons/3.png" class="inner-icon mr-3"/>
            <img src="assets/icons/5.png" class="inner-icon mr-3"/>
            <img src="assets/icons/8.png" class="inner-icon"/>
          </div>
          <button class="side-blue-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        <div class="col-md-6">
          <img src="assets/images/single-tent.jpg" class="side-img w-100">
        </div>
        <div class="col-md-6 desktop-side">
          <p class="side-double-line-blue side-title-darkBlue"><span class="side-title-lightBlue">Standards Rooms</span></p>
          <p class="medium-blue-text">Our Standard rooms offer the rustic lifestyle of the Bahariya Oasis in a convenient yet cozy environment for travelers.</p>
          <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1200 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1400 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title light-blue-text">Ameneties</p>
          <div class="mb-4">
            <img src="assets/icons/2.png" class="inner-icon mr-3"/>
            <img src="assets/icons/9.png" class="inner-icon mr-3"/>
            <img src="assets/icons/3.png" class="inner-icon mr-3"/>
            <img src="assets/icons/5.png" class="inner-icon mr-3"/>
            <img src="assets/icons/8.png" class="inner-icon"/>
          </div>
          <p class="light-blue-text note-text mb-0">*Extra beds are available upon request for an extra fee</p>
          <button class="side-blue-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        
      </div>
    </div>

    <div class="section-space-yaxis-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-spacing">
          <p class="side-double-line-blue side-title-darkBlue"><span class="side-title-lightBlue">Boutique Rooms</span></p>
          <p class="medium-blue-text">Our unique antique rooms offer spacious luxury with a story. Each of our 8 rooms are uniquely themed to represent an aspect of the rich Egyptian heritage.</p>
          <ul class="medium-blue-text">
            <li>Dantella</li>
            <li>King Farouk</li>
            <li>Kandeel</li>
            <li>Lotus</li>
            <li>Daraweesh</li>
            <li>Cleopatra</li>
            <li>Nawm El Awafi</li>
            <li>Seif</li>
          </ul>
          <p class="medium-blue-text mb-0">WeeK Day&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1400 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Week End&#160;&#160;&#160;&#160;<span class="text-part1 side-title-lightBlue">1650 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title light-blue-text">Ameneties</p>
          <div>
            <img src="assets/icons/2.png" class="inner-icon mr-3"/>
            <img src="assets/icons/9.png" class="inner-icon mr-3"/>
            <img src="assets/icons/3.png" class="inner-icon mr-3"/>
            <img src="assets/icons/5.png" class="inner-icon mr-3"/>
            <img src="assets/icons/28.png" class="inner-icon"/>
          </div>
          <button class="side-blue-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        <div class="col-md-6">
          <img src="assets/images/double-tent.jpg" class="side-img w-100">
        </div>
        
      </div>
    </div>


  </div>


</main>
@endsection