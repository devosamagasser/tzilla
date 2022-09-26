<!DOCTYPE html>
<html lang="en">

<head>

    @include('layouts.head')

</head>

<body>


    <div class="desktop-menu">
        @include('layouts.lodge-header')
    </div>

    {{-- <div id="carouselExampleControls" data-ride="carousel" class="carousel slide head-slider">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <a href="tzila-bahareya.html">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="{{asset('assets/images/slider1.jpg')}}" alt="Slide">
                    </div>

                </a>
            </div>

            <div class="carousel-item">
                <a href="tzila-camp.html">
                    <div class="overlay-gradient">
                        <img class="d-block w-100 sliderImg" src="{{asset('assets/images/camp-head.jpg')}}" alt="Slide">
                    </div>

                </a>
            </div>

            <div class="carousel-item">
                <a href="tzila-lodge.html">
                    <img class="d-block w-100 sliderImg" src="{{asset('assets/images/lodge-head.jpg')}}" alt="Slide">

                </a>
            </div>

        </div>
        <a class="carousel-control-prev gold-arrow" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="slider-arrow" aria-hidden="true">&#x27F5;</span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next gold-arrow" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="slider-arrow" aria-hidden="true">&#x27F6;</span>
            <span class="sr-only">Next</span>
        </a>
    </div> --}}
    <main>
        @yield('content')
        {{-- @include('layouts.contact') --}}

    </main>


    @include('layouts.footer')
    @include('layouts.js')
    <script>
        $(function () {
       $(document).scroll(function () {
         var $nav = $(".fixed-top");
         var $nav_img = $('.navbar-brand img');
         var $switch = $('.nav-switch img')
         $nav.toggleClass('scrolled', $(this).scrollTop() > $nav.height());
         if ($(document).scrollTop() > $nav.height()) {
           $nav_img.attr("src", "{{asset('assets/images/lodge-scroll.svg')}}");
    
         } else {
           $nav_img.attr("src", "{{asset('assets/images/lodge-fade.svg')}}");
    
    
         }
       });
    
     });
    
    
     
    </script>
</body>

</html>
