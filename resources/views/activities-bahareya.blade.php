 @extends('layouts.bahareya-app')

@section('content')
<div id="carouselExampleControls" class="carousel slide head-slider2">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg" src="{{asset('storage/'.$data['subTitle']->bahariya_room_banners)}}" alt="Slide">
        </div>
        <div class="middle-slider-text">
          <div class=" text-center m-auto mb-4">
             <img src="{{asset('assets/images/saharina-ball.png')}}" alt="Saharina Logo" class="slide-logo mb-4"  />
          </div>
        </div>
      </div>
      <!-- <div class="carousel-item active">
        <div class="overlay-gradient">
          <img class="d-block w-100 sliderImg" src="{{asset('assets/images/slide-head2.jpg')}}" alt="Slide">
        </div>
        <div class="slider-text">
          <p class="slide-title">Tzila Bahariya</p>
          <p class="slide-subtitle">A resort like no other</p>
        </div>
      </div> -->
    </div>
  </div>
    <div class="section-space-top-100">
        <div class="container">
            <div class="row my-3 mb-4">
                <div class="col-md-12 text-center">
                    <img src="{{asset('assets/images/saharina-text-logo.png')}}" class="middle-logo" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <p class="dark-blue-text page-info">{!! $data['subTitle']->bahariya_body!!}</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-xl-4 offset-xl-4 col-lg-4 offset-lg-4 col-md-6 offset-md-3">
                    <div class="d-flex justify-content-between">
                        <a href="https://www.facebook.com/Tzilabahariya/" target="_blank" class="bold-social"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/tzila_bahariya/" target="_blank" class="bold-social"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://twitter.com/tzilabahariya/" target="_blank" class="bold-social"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="row my-5">
                <div class="col-md-12 text-center">
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>
            </div>
        </div>
    </div>

    @foreach ($data['ActivitiesBahareya'] as $key => $data)
        @if ($key % 2 == 0)
            
      
    <div class="container-fluid mr-0 pr-0">
        <div class="section-space-top-100">
            <div class="row justify-content-center align-items-center mr-0">
                <div class="col-md-5 offset-md-1 mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                        class="side-title-lightBlue">{!!$data->title ?? ""!!}</span></p>
                    <p class="medium-blue-text">{!! $data->body !!}</p>
                    <ul class="page-list2">
                        @foreach (explode("\n", $data->extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>
                <div class="col-md-5 offset-md-1 pr-md-0 mr-md-0">
                    <img src="{{asset('storage/'.$data->image)}}" class="side-img w-100">
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="container-fluid ml-0 pl-0">
        <div class="section-space-top-100">
            <div class="row align-items-center ml-0">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                        class="side-title-lightBlue">{!!$data->title ?? ""!!}</span></p>
                    <p class="medium-blue-text">{!!$data->body!!}</p>
                    <ul class="page-list2">
                        @foreach (explode("\n", $data->extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>
                <div class="col-md-5 offset-md-1 pl-md-0 ml-md-0">
                    <img src="{{asset('storage/'.$data->image)}}" class="side-img w-100">
                </div>
                <div class="col-md-5 offset-md-1 desktop-side">
                    <p class="side-double-line-blue side-title-darkBlue"><span
                        class="side-title-lightBlue">{!!$data->title ?? ""!!}</span></p>
                    <p class="medium-blue-text">{!!$data->body!!}</p>
                    <ul class="page-list2">
                       
                        @foreach (explode("\n", $data->extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>

            </div>
        </div>
    </div> 
    @endif
    @endforeach

{{-- 
    <div class="container-fluid ml-0 pl-0">
        <div class="section-space-top-100">
            <div class="row align-items-center my-3 ml-0">
                <div class="col-md-6 mobile-side mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue">{{$data->djara_title ?? ""}}</p>
                    <p class="medium-blue-text">{{$data->djara_body}}</p>
                    <ul class="page-list2">
                        @foreach (explode("\n", $data->djara_extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>
                <div class="col-md-5 offset-md-1 pl-md-0 ml-md-0">
                    <img src="{{asset('storage/'.$data->djara_image)}}" class="side-img w-100">
                </div>
                <div class="col-md-5 offset-md-1 desktop-side">
                    <p class="side-double-line-blue side-title-darkBlue">{{$data->djara_title ?? ""}}</p>
                    <p class="medium-blue-text">{{$data->djara_body}}</p>
                    <ul class="page-list2">
                       
                        @foreach (explode("\n", $data->djara_extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>

            </div>
        </div>
    </div>

    <div class="container-fluid mr-0 pr-0">
        <div class="section-space-yaxis-100">
            <div class="row justify-content-center align-items-center my-3 mr-0">
                <div class="col-md-5 offset-md-1 mobile-spacing">
                    <p class="side-double-line-blue side-title-darkBlue">{{$data->offroading_title ?? ""}}</p>
                    <p class="medium-blue-text">{{$data->offroading_body}}</p>
                    <ul class="page-list2">
                        @foreach (explode("\n", $data->offroading_extry);
                        as $item)
                            
                        <li>{{$item}}</li>
                        @endforeach
                    </ul>
                    <a href="{{route('send.request')}}"><button class="bold-btn">Send a Request</button></a>
                </div>
                <div class="col-md-5 offset-md-1 pr-md-0 mr-md-0">
                    <img src="{{asset('storage/'.$data->offroading_image)}}" class="side-img w-100">
                </div>
            </div>
        </div>
    </div> --}}
@endsection
