@extends('layouts.lodge-app')

@section('content')
    <div id="carouselExampleControls" class="carousel slide head-slider2">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="overlay-gradient">
                    <img class="d-block w-100 sliderImg"
                        src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $data['images'][0])) }}"
                        alt="Slide">
                </div>
            </div>
        </div>
        {{-- <a class="carousel-control-prev gold-arrow" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="slider-arrow" aria-hidden="true">&#x27F5;</span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next gold-arrow" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="slider-arrow" aria-hidden="true">&#x27F6;</span>
            <span class="sr-only">Next</span>
        </a> --}}
    </div>
    <main>
        <div class="container">

            @foreach ($data['LodgeRoom'] as $key => $item)
                @if ($key % 2 == 0)
                    @if (count($data['LodgeRoom']) == $key + 1)
                        <div class="section-space-yaxis-100">
                        @else
                            <div class="section-space-top-100">
                    @endif
                    <div class="row justify-content-center align-items-center my-3">
                        <div class="col-md-6 mobile-side mobile-spacing">
                            <p class="side-double-line-green side-title-darkBlue"><span
                                    class="side-title-green">{{ $item->title }}</span></p>
                            <p class="medium-blue-text">
                                {{ $item->body }}
                            </p>
                            <!-- <p class="medium-blue-text mb-0">&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-green"> {{ $item->weeK_day }} EGP</span><span
                                    class="text-part2 dark-blue-text">/night</span></p> -->
                                    <div class="mob" style="
    display: flex;
    /* background: #9da7896e; */
    /* align-content: center; */
    /* align-items: center; */
    /* padding: 2rem; */
    /* border: none; */
    /* flex-direction: row; */
">

    <table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive">
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
        
    
    
        <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    /* text-align: center; */
    /* padding: 0 5rem; */
" colspan="100000"><span style="
    text-align: center;
    display: flex;
    justify-content: center;
    padding-left: 3rem;
">Weekdays</span></td>
        
   <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    text-align: center;
" colspan="100000"></td></tr>
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    border-top: transparent;
"><large><div id="print-foot"><i class="fas fa-male guest-icon" <="" i=""></i></div></large></td>
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large> ${{$item->single_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    /* background: #e0dada; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->double}} LE</div></large></td>
     
    
    </tr>
    @if ($item->triple != 0)
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
    <large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>


        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->triple}} LE</div></large></td>

     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    
<td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
">

    
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;

"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table><table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive mob-marg">
    
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
    
    
        
        <td colspan="5" class="l-padded medium-blue-text" style="
    border-top: transparent;
    padding-left: 3.5rem;
"><div>Weekend
</div></td>
   </tr>
    <tr style="
    direction: rtl;
">
    
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large>${{$item->single_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single_end}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->double_end}} LE</div></large></td>
     
    
    </tr>
    @if ($item->triple_end != 0)
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->triple_end}} LE</div></large></td>
     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width: 6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width: 6rem;
"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table>
      </div>
                            <!-- <p class="medium-blue-text mb-0">Weekend&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-green"> {{ $item->week_end }} EGP</span><span
                                    class="text-part2 dark-blue-text">/night</span></p> -->
                            <div class="d-flex justify-content-between w-50 my-3">
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                    {{ $item->sqm }} sqm</p>
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                    {{ $item->adults }} adults</p>
                            </div>
                            <p class="slide-title green-text  mt-5 mb-0">Ameneties</p>
                            <div>
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach

                            </div>
                            <button class="side-green-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>
                        </div>
                        <div class="col-md-6">
                            <!-- <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"> -->
                            <div id="roomSlider{{ $item->id }}" class="carousel slide room-slider" data-ride="carousel">
                                <div class="carousel-inner">
                                    @php
                                        $data['LodgeRoom_images'] = explode(',', $item->image);
                                    @endphp
                                    @foreach ($data['LodgeRoom_images'] as $key => $image)
                                        <div class="carousel-item {{ $key == 0 ? ' active' : '' }}">
                                            <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                                class="side-img w-100" />
                                        </div>
                                    @endforeach
                                </div>
                                <div class="arrow-row">
                                    <button class="carousel-control-prev" type="button" data-target="#roomSlider{{ $item->id }}"
                                        data-slide="prev">
                                        <img src="{{ asset('assets/images/long-arrow-left.svg') }}" />
                                        <span class="sr-only">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-target="#roomSlider{{ $item->id }}"
                                        data-slide="next">
                                        <img src="{{ asset('assets/images/long-arrow-up.svg') }}" />
                                        <span class="sr-only">Next</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 desktop-side">
                            <p class="side-double-line-green side-title-darkBlue"><span
                                    class="side-title-green">{{ $item->title }}</span></p>
                            <p class="medium-blue-text">
                                {{ $item->body }}
                            </p>
                            <!-- <p class="medium-blue-text mb-0">&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-green"> {{ $item->weeK_day }} EGP</span><span
                                    class="text-part2 dark-blue-text">/night</span></p> -->
                                    <div class="mob" style="
    display: flex;
    /* background: #9da7896e; */
    /* align-content: center; */
    /* align-items: center; */
    /* padding: 2rem; */
    /* border: none; */
    /* flex-direction: row; */
">

    <table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive">
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
        
    
    
        <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    /* text-align: center; */
    /* padding: 0 5rem; */
" colspan="100000"><span style="
    text-align: center;
    display: flex;
    justify-content: center;
    padding-left: 3rem;
">Weekdays</span></td>
        
   <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    text-align: center;
" colspan="100000"></td></tr>
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    border-top: transparent;
"><large><div id="print-foot"><i class="fas fa-male guest-icon" <="" i=""></i></div></large></td>
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large> ${{$item->single_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    /* background: #e0dada; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->double}} LE</div></large></td>
     
    
    </tr>
    
    @if ($item->triple != 0)
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
    <large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->triple}} LE</div></large></td>

     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    
<td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
">

    
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;

"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table><table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive mob-marg">
    
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
    
    
        
        <td colspan="5" class="l-padded medium-blue-text" style="
    border-top: transparent;
    padding-left: 3.5rem;
"><div>Weekend
</div></td>
   </tr>
    <tr style="
    direction: rtl;
">
    
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large>${{$item->single_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single_end}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->double_end}} LE</div></large></td>
     
    
    </tr>
    @if ($item->triple_end != 0)
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->triple_end}} LE</div></large></td>
     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    width:6rem;
    font-size: 14px;
    text-align: center;
"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table>
      </div>
                            <!-- <p class="medium-blue-text mb-0">Weekend&#160;&#160;&#160;&#160;<span
                                    class="text-part1 side-title-green"> {{ $item->week_end }} EGP</span><span
                                    class="text-part2 dark-blue-text">/night</span></p> -->
                            <div class="d-flex justify-content-between w-50 my-3">
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                                    {{ $item->sqm }} sqm</p>
                                <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                                    {{ $item->adults }} adults</p>
                            </div>

                            <p class="slide-title green-text  mt-5 mb-0">Ameneties</p>
                            <div>
                                @foreach (json_decode($item->ameneties, true) as $amenety)
                                    <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                                @endforeach

                            </div>
                            <button class="side-green-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>
                        </div>

                    </div>
        </div>
    @else
        @if (count($data['LodgeRoom']) == $key + 1)
            <div class="section-space-yaxis-100">
            @else
                <div class="section-space-top-100">
        @endif

        <div class="row justify-content-center align-items-center my-3">

            <div class="col-md-6 mobile-spacing">
                <p class="side-double-line-green side-title-darkBlue"><span
                        class="side-title-green">{{ $item->title }}</span>
                </p>
                <p class="medium-blue-text">{{ $item->body }}.</p>
                <!-- <p class="medium-blue-text mb-0">&#160;&#160;&#160;&#160;<span
                        class="text-part1 side-title-green">{{ $item->weeK_day }} EGP</span><span
                        class="text-part2 dark-blue-text">/night</span></p> -->
                
                <!-- <p class="medium-blue-text mb-0">Weekend&#160;&#160;&#160;&#160;<span
                        class="text-part1 side-title-green">{{ $item->week_end }} EGP</span><span
                        class="text-part2 dark-blue-text">/night</span></p> -->
                        <div   class="mob" style="
                        
    display: flex;
    /* background: #9da7896e; */
    /* align-content: center; */
    /* align-items: center; */
    /* padding: 2rem; */
    /* border: none; */
    /* flex-direction: row; */
">

    <table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive">
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
        
    
    
        <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    /* text-align: center; */
    /* padding: 0 5rem; */
" colspan="100000"><span style="
    text-align: center;
    display: flex;
    justify-content: center;
    padding-left: 3rem;
">Weekdays</span></td>
        
   <td class="r-padded medium-blue-text" style="
    border-top: transparent;
    /* width: 100%; */
    /* margin: 2rem; */
    text-align: center;
" colspan="100000"></td></tr>
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    border-top: transparent;
"><large><div id="print-foot"><i class="fas fa-male guest-icon" <="" i=""></i></div></large></td>
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large> ${{$item->single_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    /* background: #e0dada; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->double}} LE</div></large></td>
     
    
    </tr>
    @if ($item->triple != 0)
    <tr style="
    direction: rtl;
">
    <td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
"><large><i class="fas fa-male guest-icon" <="" i=""></i>
</large>
<large><i class="fas fa-male guest-icon" <="" i=""></i></large>
    <large><i class="fas fa-male guest-icon" <="" i=""></i></large>
</td>

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->triple}} LE</div></large></td>

     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    
<td colspan="3" class="l-padded medium-blue-text" style="
    text-align: center;
    /* display: flex; */
    border-top: transparent;
">

    
</td>
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table><table style="
    /* width: 20rem; */
    /* text-align: center; */
    /* float: right; */
    flex-direction: column;
    /* display: flex; */
    /* margin: auto; */
    /* border-top: transparent; */
" class="table table-responsive mob-marg">
    
  <thead style="/* direction: rtl; */">
    <tr style="
    /* border: transparent; */
">
    
    
        
        <td colspan="5" class="l-padded medium-blue-text" style="
    border-top: transparent;
    padding-left: 3.5rem;
"><div>Weekend
</div></td>
   </tr>
    <tr style="
    direction: rtl;
">
    
    
        <td class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    width: 2rem;
    background: #e0dada;
    /* padding: 0.4rem; */
" colspan="3"><large>${{$item->single_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    background: #e0dada;
    direction: ltr;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->single_end}} LE</div></large></td>
     
    
    </tr>
    
    <tr style="
    direction: rtl;
">
    
    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->double_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
">{{$item->double_end}} LE</div></large></td>
     
    
    </tr>
    @if ($item->triple_end != 0)
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    direction: ltr;
    background: #e0dada;
"><large>${{$item->triple_end_dollar}}</large></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    border: 1px solid #14284d;
    text-align: center;
    vertical-align: middle;
    direction: ltr;
    background: #e0dada;
"><large><div id="print-foot" style="
    /* direction: ltr; */
"> {{$item->triple_end}} LE</div></large></td>
     
    
    </tr>
    @endif
    <tr style="
    direction: rtl;
">
    

    
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;
"><p style="
    color: #e0cd95;
">(Foreigners)</p></td>
        <td colspan="3" class="l-padded medium-blue-text" style="
    padding: 0.3rem;
    font-size: 14px;
    text-align: center;
    width:6rem;

"><div id="print-foot" style="
    /* direction: ltr; */
    color: #e0cd95;
">(Residents)</div><p></p></td>
     
    
    </tr>
    
       
  </thead>
  </table>
      </div>
                <div class="d-flex justify-content-between w-50 my-3">
                    <p class="mb-0 dark-blue-text"><span class="pe-7s-box2 page-info2 align-middle"></span>
                        {{ $item->sqm }} sqm</p>
                    <p class="mb-0 dark-blue-text"><span class="pe-7s-users page-info2 align-middle"></span>
                        {{ $item->adults }} adults</p>
                </div>
                <p class="slide-title green-text mt-5 mb-0">Ameneties</p>
                <div>
                    @foreach (json_decode($item->ameneties, true) as $amenety)
                        <img src="{{ asset($amenety) }}" class="inner-icon mr-3" />
                    @endforeach

                </div>
                <button class="side-green-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>
            </div>

            <div class="col-md-6">
                <!-- <img src="{{ asset('storage/' . $item->image) }}" class="side-img w-100"> -->
                <div id="roomSlider{{ $item->id }}" class="carousel slide room-slider" data-ride="carousel">
                    <div class="carousel-inner">
                        @php
                            $data['LodgeRoom_images'] = explode(',', $item->image);
                        @endphp
                        @foreach ($data['LodgeRoom_images'] as $key => $image)
                            <div class="carousel-item {{ $key == 0 ? ' active' : '' }}">
                                <img src="{{ asset('storage/' . str_ireplace(['[', '"', ';', ']'], '', $image)) }}"
                                    class="side-img w-100" />
                            </div>
                        @endforeach
                    </div>
                    <div class="arrow-row">
                        <button class="carousel-control-prev" type="button" data-target="#roomSlider{{ $item->id }}"
                            data-slide="prev">
                            <img src="{{ asset('assets/images/long-arrow-left.svg') }}" />
                            <span class="sr-only">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-target="#roomSlider{{ $item->id }}"
                            data-slide="next">
                            <img src="{{ asset('assets/images/long-arrow-up.svg') }}" />
                            <span class="sr-only">Next</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
        </div>
        @endif
        <div class="modal fade" id="bookRoom-{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content form-modal">
                    <div class="modal-body">
                        <form action="{{ route('lodge-rooms-book', ['id' => $item->id]) }}" method="POST"
                            id="booking_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">X</span>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div class="input-group mr-2 mb-4">
                                        <div class="select calendar-select w-100">
                                            <input class="form-control nav-selection-bar date-input input from"
                                                type="text" required placeholder="Check In - Out" name="from"
                                                id="from" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div class="input-group mr-2 mb-4">
                                        <div class="select calendar-select w-100">
                                            <input class="form-control nav-selection-bar date-input input to"
                                                type="text" required placeholder="Check In - Out" name="to"
                                                required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div
                                        class="number page-counter d-flex justify-content-between align-items-center mb-5">
                                        <label><i class="fas fa-bed"></i> Guests</label>
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <i class="fas fa-male guest-icon"></i>
                                                <span class="mr-2 guest-type">Adult</span>
                                                <div>
                                                    <span class="minus"><i class="fas fa-caret-left"></i></span>
                                                    <input type="text" value="0" name="adults_number" required />
                                                    <span class="plus"><i class="fas fa-caret-right"></i></span>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <i class="fas fa-child guest-icon"></i>
                                                <span class="mr-2 guest-type">Kid</span>
                                                <div>
                                                    <span class="minus"><i class="fas fa-caret-left"></i></span>
                                                    <input type="text" value="0" name="children" required />
                                                    <span class="plus"><i class="fas fa-caret-right"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    {{-- <button type="submit" class="side-blue-btn2">BOOK</button> --}}
                                    <button class="side-green-btn my-3 animated-btn mt-5" data-toggle="modal"
                                data-target="#bookRoom-{{ $item->id }}">Book <span
                                    class="animated-arrow">&#8594;</span></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        </div>


    </main>
@endsection
