<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript " src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js "></script>

<script type="text/javascript " src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js "></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
 <script src="https://www.google.com/recaptcha/api.js"></script>


<script src="{{ asset('assets/js/datePicker.js') }}"></script>


<script type="text/javascript">
    $(function(){
    
      $('#booking_submit').click(function() {
        $('#booking_form').submit(); 
      });
    
      if ($("#booking_form").length > 0) { 
        $("#booking_form").validate({ 
            rules: {
                destination: 'required',
                from: 'required',
                to: 'required',
                adults_number: {
                    required:true,
                    min:1
                }
            },
            messages: {
                destination: 'Destination is required.',
                from: 'From is required.',
                to: 'To is required.',
                adults_number: {
                    required:'Adults Number is required.',
                    min:'Adults number must be greater than 0'
                },
            },
            errorPlacement: function(error, element) {
                // if (element.type == 'checkbox') {
                //     // error.appendTo(element.parent());
                //     error.appendTo(element.parent().next("label"));
                // }
                if (element.attr("name") == "adults_number" ) {
                    error.appendTo(element.parent().parent().parent().parent().parent());
                    // error.appendTo(element.parent().next("label"));
                }
                else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                $('body').append('<div id="cboxOverlay"></div>');
                $('#cboxOverlay').show();
                form.submit();
            }
        });
      }
    });
    </script>
{{-- <script type="text/javascript">
    var prevScrollpos = window.pageYOffset;
    window.onscroll = function() {

        var currentScrollpos = window.pageYOffset;
        if (prevScrollpos > currentScrollpos) {
            setTimeout(function() {
                document.getElementById('navbarline').style.cssText =
                    "display: block; transition: ease-in-out 0.1s";
            }, 100);

        } else {
            setTimeout(function() {
                document.getElementById('navbarline').style.cssText =
                    "display: none; transition: ease-in-out 0.1s";
            }, 100);
        }

        prevScrollpos = currentScrollpos;

    }
</script> --}}
<script type="text/javascript">
    $(document).ready(function() {
        $('.offers-carousel').owlCarousel({
            autoplay:true,
            autoplayTimeout:2500,
            loop: true,
            margin: 30,
            responsiveClass: true,
            stagePadding: 0,
            dots: false,
            nav: true,
            navText: ["<span>&#x27F5;</span>", "<span >&#x27F6;</span>"],
            responsive: {
                0: {
                    items: 1.5,
                },
                600: {
                    items: 2,
                },
                1000: {
                    items: 3,
                }
            }
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.gallery-carousel').owlCarousel({
            autoplay:true,
            autoplayTimeout:2500,
            loop: true,
            margin: 30,
            responsiveClass: true,
            stagePadding: 0,
            center: true,
            dots: false,
            nav: true,
            navText: ["<span>&#x27F5;</span>", "<span >&#x27F6;</span>"],
            responsive: {
                0: {
                    items: 1.5,
                },
                600: {
                    items: 1.5,
                },
                1000: {
                    items: 1.5,
                }
            }
        })
    });
</script>
<script>
    $('.menu, .overlay').click(function() {
        $('.menu').toggleClass('clicked');

        $('#mobileNav').toggleClass('show');

    });
</script>
<script>
    $(document).ready(function() {
        $('.book-btn').on('click', function(e) {
            $('.book-btn').toggleClass("expandCloseicon");
            $('.book-btn-expand').toggleClass("displayexpand");
            e.preventDefault();
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.minus').click(function() {
            var $input = $(this).parent().find('input');
            var count = parseInt($input.val()) - 1;
            count = count < 1 ? 0 : count;
            $input.val(count);
            $input.change();
            return false;
        });
        $('.plus').click(function() {
            var $input = $(this).parent().find('input');
            $input.val(parseInt($input.val()) + 1);
            $input.change();
            return false;
        });
    });
</script>
 <script>
   function onSubmit(token) {
     document.getElementById("contact-form").submit();
   }
 </script>

</html>
