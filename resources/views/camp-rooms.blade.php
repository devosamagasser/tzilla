@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="overlay-gradient">
        <img class="d-block w-100 sliderImg" src="assets/images/camp-room-head.jpg" alt="Slide">
      </div>
      <div class="slider-text">
        <p class="slide-title">Tzila Camp</p>
        <p class="slide-subtitle side-title-gold">Embracing Nature</p>
      </div>
    </div>
  </div>
</div>
<main>
  <div class="container">
    <div class="section-space-top-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-side mobile-spacing">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Tents</span></p>
          <p class="medium-blue-text mb-0">Our 4mx4m tents offer a cozy glamping ambiance for those seeking a comfortable desert experience.</p>
          <p class="medium-blue-text note-text font-italic">Prices exclude the protectorate ticket which are purchased separately at the entrance</p>
          <p class="medium-blue-text mb-0">Single Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">900 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Double Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1200 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Triple Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1500 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Quadruple Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1800 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title gold-text">Ameneties</p>
          <div>
            <img src="assets/icons/2.png" class="inner-icon mr-3"/>
            <img src="assets/icons/9.png" class="inner-icon mr-3"/>
            <img src="assets/icons/26.png" class="inner-icon mr-3"/>
            <img src="assets/icons/27.png" class="inner-icon mr-3"/>
            <img src="assets/icons/25.png" class="inner-icon"/>
          </div>
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        <div class="col-md-6">
          <img src="assets/images/single-tent.jpg" class="side-img w-100">
        </div>
        <div class="col-md-6 desktop-side">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Tents</span></p>
          <p class="medium-blue-text mb-0">Our 4mx4m tents offer a cozy glamping ambiance for those seeking a comfortable desert experience.</p>
          <p class="medium-blue-text note-text font-italic">Prices exclude the protectorate ticket which are purchased separately at the entrance</p>
          <p class="medium-blue-text mb-0">Single Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">900 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Double Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1200 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Triple Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1500 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="medium-blue-text mb-0">Quadruple Tent&#160;&#160;&#160;&#160;<span class="text-part1 side-title-gold">1800 LE</span><span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title gold-text">Ameneties</p>
          <div>
            <img src="assets/icons/2.png" class="inner-icon mr-3"/>
            <img src="assets/icons/9.png" class="inner-icon mr-3"/>
            <img src="assets/icons/26.png" class="inner-icon mr-3"/>
            <img src="assets/icons/27.png" class="inner-icon mr-3"/>
            <img src="assets/icons/25.png" class="inner-icon"/>
          </div>
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        
      </div>
    </div>

    <div class="section-space-top-100">
      <div class="row justify-content-center align-items-center my-3">
        
        <div class="col-md-6 mobile-spacing">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Make it Deluxe</span></p>
          <p class="medium-blue-text">Double the space double the luxury. Our deluxe tents are basically two tents combined together to provide you with a spacious feel. Here you’ll have your own seating lounge within your sleeping quarters.</p>
          <p class="text-part1 side-title-gold">+200 L.E <span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title gold-text">Ameneties</p>
          <div>
            <img src="assets/icons/28.png" class="inner-icon"/>
          </div>
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>

        <div class="col-md-6">
          <img src="assets/images/double-tent.jpg" class="side-img w-100">
        </div>
        
      </div>
    </div>


    <div class="section-space-yaxis-100">
      <div class="row justify-content-center align-items-center my-3">
        <div class="col-md-6 mobile-side mobile-spacing">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Toilets</span></p>
          <p class="medium-blue-text">Tzila Camp has six fully functioning toilet facilities that are well lit and cleaned regularly to ensure your comfort.</p>
          <!-- <p class="text-part1 side-title-gold">1,500 L.E <span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title gold-text">Ameneties</p>
          <div>
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/9.png" class="inner-icon mr-3">
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/2.png" class="inner-icon">
          </div> -->
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        <div class="col-md-6">
          <img src="assets/images/triple-tent.jpg" class="side-img w-100">
        </div>
        <div class="col-md-6 desktop-side">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Toilets</span></p>
          <p class="medium-blue-text">Tzila Camp has six fully functioning toilet facilities that are well lit and cleaned regularly to ensure your comfort.</p>
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>
        
      </div>
    </div>

    <!-- <div class="section-space-top-100">
      <div class="row justify-content-center align-items-center my-3">
        
        <div class="col-md-6 mobile-spacing">
          <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Quadruple Tent</span></p>
          <p class="medium-blue-text">Tzila Camp has up to 100 large tents, that can accommodate more than 400 people at a time. Designed with maximum flexibility and comfort, each tent is beautifully furnished using simple tools to provide you “homey” feeling</p>
          <p class="text-part1 side-title-gold">1,800 L.E <span class="text-part2 dark-blue-text">/night</span></p>
          <p class="slide-title gold-text">Ameneties</p>
          <div>
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/9.png" class="inner-icon mr-3">
            <img src="assets/icons/1.png" class="inner-icon mr-3">
            <img src="assets/icons/2.png" class="inner-icon">
          </div>
          <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
        </div>

        <div class="col-md-6">
          <img src="assets/images/quad-tent.jpg" class="side-img w-100">
        </div>
        
      </div>
    </div>

    <div class="section-space-yaxis-100">
      <div class="row justify-content-center align-items-center my-3">
          <div class="col-md-6 mobile-side mobile-spacing">
            <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Make it Deluxe</span></p>
            <p class="medium-blue-text">Tzila Camp has up to 100 large tents, that can accommodate more than 400 people at a time. Designed with maximum flexibility and comfort, each tent is beautifully furnished using simple tools to provide you “homey” feeling</p>
            <p class="text-part1 side-title-gold">+200 L.E <span class="text-part2 dark-blue-text">/night</span></p>
            <p class="slide-title gold-text">Ameneties</p>
            <div>
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/9.png" class="inner-icon mr-3">
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/2.png" class="inner-icon">
            </div>
            <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
          </div>
          <div class="col-md-6">
            <img src="assets/images/deluxe-tent.jpg" class="side-img w-100">
          </div>
          <div class="col-md-6 desktop-side">
            <p class="side-double-line-gold side-title-darkBlue"><span class="side-title-gold">Make it Deluxe</span></p>
            <p class="medium-blue-text">Tzila Camp has up to 100 large tents, that can accommodate more than 400 people at a time. Designed with maximum flexibility and comfort, each tent is beautifully furnished using simple tools to provide you “homey” feeling</p>
            <p class="text-part1 side-title-gold">+200 L.E <span class="text-part2 dark-blue-text">/night</span></p>
            <p class="slide-title gold-text">Ameneties</p>
            <div>
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/9.png" class="inner-icon mr-3">
              <img src="assets/icons/1.png" class="inner-icon mr-3">
              <img src="assets/icons/2.png" class="inner-icon">
            </div>
            <button class="side-gold-btn my-3 animated-btn mt-5">Book <span class="animated-arrow">&#8594;</span></button>
          </div>
          
      </div>
    </div> -->


  </div>


</main>
@endsection