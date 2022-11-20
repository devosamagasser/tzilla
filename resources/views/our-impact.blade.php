@extends('layouts.app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
            @if ($data['ourImpact']->banner)
            <img class="d-block w-100 sliderImg" src="{{ asset('storage/'.$data['ourImpact']->banner) }}" alt="Slide">
            @else
            <img class="d-block w-100 sliderImg" src="{{asset('assets/images/impact-head.jpg')}}" alt="Slide">
            @endif
        </div>
        <div class="slider-text">
          <p class="slide-title">Embracing</p>
          <p class="side-subtitle">Unique Cultures</p>
        </div>
      </div>
    </div>
  </div>
    <div class="contact-section">
        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <p class="mid-title dark-blue-text">Community</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <p class="dark-blue-text page-info">{{$data['ourImpact']->community}}.</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-12 text-center pt-5">
                        <p class="mid-title dark-blue-text">Sustainability</p>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <p class="dark-blue-text page-info">{{$data['ourImpact']->sustainability}}.</p>
                    </div>
                </div>

            </div>
        </div>
        <div class="owl-carousel owl-theme gallery-carousel">
           @foreach ($data['images'] as $item)
            <div class="item">
                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $item)) ?? ""}}" />
            </div>
            @endforeach
        </div>


        <div class="section-space-yaxis-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <p class="mid-title dark-blue-text">Awareness</p>
                    </div>
                </div>
                <div class="row align-items-center mb-5">
                    <div class="col-md-12 text-center">
                        <p class="dark-blue-text page-info">{{$data['ourImpact']->awareness}}.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <img src="{{asset('assets/images/pyramids-collection.svg')}}" class="collection-pattern-icon" />
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
