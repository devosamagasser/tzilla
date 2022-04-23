<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.head')
</head>

<body>

    <div class="mobile-menu fixed-top">
        @include('layouts.header')
    </div>

    <div class="desktop-menu">
        @include('layouts.navbar')
    </div>

       @yield('content')
   

    <footer>
        <div class="footer-section mobile-footer">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <a href="{{route('home')}}"><img src="assets/images/Hospitality.png" class="tzila-logo" /></a>
                    </div>
                    <div class="col-8 offset-2 text-center my-3">
                        <p class="mobile-footer-title">Connect With Us</p>
                        <div class="d-flex justify-content-between">
                            <a href="https://m.facebook.com/TzilaLodge/" class="social-footer"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com/tzila_lodge?utm_medium=copy_link" class="social-footer"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="tel:+20-12-7122-6771" class="social-footer"><i class="fas fa-phone"></i></a>
                            <a href="https://goo.gl/maps/MQBQ9aQMagSpy1gY9" class="social-footer"><i
                                    class="fas fa-map-marker-alt"></i></a>
                        </div>
                    </div>
                </div>

                <hr class="footer-border pb-3" />

                <div class="row">
                    <div class="col-6">
                        <p class="mobile-footer-title">Locations</p>
                        <ul class="footer-list">
                            <li class="mb-3"><a href="{{route('tzila-camp')}}">Tzila Camp</a></li>
                            <li class="mb-3"><a href="{{route('tzila-lodge')}}">Tzila Lodge</a></li>
                            <li class="mb-3"><a href="{{route('tzila-bahareya')}}">Tzila Bahariya</a></li>
                            <li class="mb-3"><a href="{{route('who-we-are')}}">About Us</a></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <p class="mobile-footer-title">Information</p>
                        <ul class="footer-list">
                            <li class="mb-3"><a href="{{route('offers')}}">Offers</a></li>
                            <li class="mb-3">Contact</li>
                            <li class="mb-3"><a href="{{route('reservation-policy')}}">Reservation Policy</a></li>
                            <li class="mb-3">Sitemap</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-section desktop-footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{route('home')}}">
                            <img src="assets/images/Hospitality.png" class="tzila-logo" />
                        </a>
                    </div>
                    <div class="col-md-3">
                        <p class="footer-title">Locations</p>
                        <ul class="footer-list">
                            <li class="mb-3"><a href="{{route('tzila-camp')}}">Tzila Camp</a></li>
                            <li class="mb-3"><a href="{{route('tzila-lodge')}}">Tzila Lodge</a></li>
                            <li class="mb-3"><a href="{{route('tzila-bahareya')}}">Tzila Bahariya</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <p class="footer-title">Information</p>
                        <ul class="footer-list">
                            <li class="mb-3"><a href="{{route('who-we-are')}}">About Us</a></li>
                            <li class="mb-3"><a href="{{route('offers')}}">Offers</a></li>
                            <li class="mb-3">Contact</li>
                            <li class="mb-3"><a href="{{route('reservation-policy')}}">Reservation Policy</a></li>
                            <li class="mb-3">Sitemap</li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <p class="footer-title">Connect With Us</p>
                        <div class="d-flex justify-content-between">
                            <a href="https://m.facebook.com/TzilaLodge/" class="social-footer"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com/tzila_lodge?utm_medium=copy_link" class="social-footer"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="tel:+20-12-7122-6771" class="social-footer"><i class="fas fa-phone"></i></a>
                            <a href="https://goo.gl/maps/MQBQ9aQMagSpy1gY9" class="social-footer"><i
                                    class="fas fa-map-marker-alt"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyrights-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p class="mb-0">© <a href="https://o-projects.org/">O-Projects</a>. All rights
                            reserved 2021</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
        @include('layouts.js')

        <script>

            $(function () {
              $(document).scroll(function () {
                var $nav = $(".fixed-top");
                var $nav_img = $('.navbar-brand img');
                var $cart = $('.nav-cart img');
                var $switch = $('.nav-switch img')
                $nav.toggleClass('scrolled', $(this).scrollTop() > $nav.height());
                if ($(document).scrollTop() > $nav.height()) {
                  $nav_img.attr("src", "assets/images/Hospitality.png");
        
                } else {
                  $nav_img.attr("src", "assets/images/Hospitality.png");
        
        
                }
              });
        
            });
        
          </script>
          <script type="text/javascript">
        
              var prevScrollpos = window.pageYOffset;
              window.onscroll = function() {
        
              var currentScrollpos = window.pageYOffset;
              if(prevScrollpos > currentScrollpos) {
                  setTimeout(function () {
                    document.getElementById('navbarline').style.cssText ="display: block; transition: ease-in-out 0.1s";
                  }, 100);
                    
              } else {
                 setTimeout(function () {
                    document.getElementById('navbarline').style.cssText ="display: none; transition: ease-in-out 0.1s";
                  }, 100);
              }
        
              prevScrollpos = currentScrollpos;
        
              }
        
          </script>
          <script type="text/javascript">
              $(document).ready(function(){
                  $('.bahariya-offers').owlCarousel({
                    loop:true,
                    margin:30,
                    responsiveClass:true,
                    stagePadding: 50,
                    dots: false,
                    nav:true,
                    navText : ["<span>&#x27F5;</span>","<span >&#x27F6;</span>"],
                    responsive:{
                        0:{
                            items:1,
                        },
                        600:{
                            items:2,
                        },
                        1000:{
                            items:3,
                        }
                    }
                })
              });
          </script>
          <script type="text/javascript">
              $(document).ready(function(){
                  $('.lodge-offers').owlCarousel({
                    loop:true,
                    margin:30,
                    responsiveClass:true,
                    stagePadding: 50,
                    dots: false,
                    nav:true,
                    navText : ["<span>&#x27F5;</span>","<span >&#x27F6;</span>"],
                    responsive:{
                        0:{
                            items:1,
                        },
                        600:{
                            items:2,
                        },
                        1000:{
                            items:3,
                        }
                    }
                })
              });
          </script>
          <script type="text/javascript">
              $(document).ready(function(){
                  $('.camp-offers').owlCarousel({
                    loop:false,
                    margin:30,
                    responsiveClass:true,
                    stagePadding: 0,
                    dots: false,
                    nav:true,
                    navText : ["<span>&#x27F5;</span>","<span >&#x27F6;</span>"],
                    responsive:{
                        0:{
                            items:1,
                        },
                        600:{
                            items:2,
                        },
                        1000:{
                            items:3,
                        }
                    }
                })
              });
          </script>
          
            <script>
                $('.menu, .overlay').click(function () {
                  $('.menu').toggleClass('clicked');
                  
                  $('#mobileNav').toggleClass('show');
                  
                });
            </script>
</body>

</html>
