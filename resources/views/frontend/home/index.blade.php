@extends('layouts.frontend')
@section('content')
    <section class="home-banner-area">
        <div class="home-banner-slider swiper">
            <div class="swiper-wrapper">
                @foreach ($sliders as $slider)
                    <div class="swiper-slide">
                        <img src="{{ $slider->image->getUrl() }}" alt="Slider">
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!--<section class="expected-key-area">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-md-12">-->
    <!--                <div class="expected-key-area-wraper">-->
    <!--                    <div class="row">-->
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fas fa-user-nurse"></i></div>-->
    <!--                            <h4 class="ekf-title">Exhibitors</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ $content['exhibitors'] }}</div>-->
    <!--                        </div>-->
            
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fas fa-users"></i></div>-->
    <!--                            <h4 class="ekf-title">Visitors</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ number_format($content['visitors']) }}+</div>-->
    <!--                        </div>-->
            
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fas fa-users"></i></div>-->
    <!--                            <h4 class="ekf-title">Delegates</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ $content['delegates'] }}+</div>-->
    <!--                        </div>-->
            
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fas fa-store-alt"></i></div>-->
    <!--                            <h4 class="ekf-title">Exhibit Area</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ $content['exhibitArea'] }} sqm</div>-->
    <!--                        </div>-->
            
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fab fa-microsoft"></i></div>-->
    <!--                            <h4 class="ekf-title">Brands</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ $content['brands'] }}+</div>-->
    <!--                        </div>-->
            
    <!--                        <div class="col-md-2 col-6 ekf-item text-center">-->
    <!--                            <div class="ekf-icon"><i aria-hidden="true" class="fas fa-city"></i></div>-->
    <!--                            <h4 class="ekf-title">Countries</h4>-->
    <!--                            <div class="ekf-count theme-color">{{ $content['countries'] }}</div>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <!-- intro-content S -->
    <section class="home-intro-content-area">
        <div class="container">
            
            <div class="row">
                <div class="col-md-12">
                    <div class="intro-content-wrap pb-68" id="pb-68">
                        <h2 class="intro-title">{{ $content['countdownTitle'] }}</h2>
                        <h4 class="address">{{ $content['address'] }}</h4>
                        <div class="into_pera">
                            {!! $content['introduction'] ?? '' !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="expo-countdown-wrapper">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="expo-countdown-content-wrap">
                            <p class="expo-time">{{ \Carbon\Carbon::parse($content['startDate'])->format('jS M') }} – {{ \Carbon\Carbon::parse($content['endDate'])->format('jS M, Y') }}</p>
                        </div>
                        <div id="countdown"
                        data-day-month-year="{{ \Carbon\Carbon::parse($content['startDate'])->format('m/d/Y') }}">
                            <ul>
                                <li><span id="days"></span>days</li>
                                <li><span id="hours"></span>Hours</li>
                                <li><span id="minutes"></span>Minutes</li>
                                <li><span id="seconds"></span>Seconds</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="expo-intro-video mt-4 mt-lg-0">
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="{{ $content['videoLink'] }}&autoplay=1&mute=1"
                                    title="YouTube video player"
                                    frameborder="0"
                                    allow="autoplay; accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </section>
    <!-- Subscribtion E -->

  
    <section id="chairman_message">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Swiper Slider Start -->
                    <div class="message-slider swiper">
                        <div class="swiper-wrapper">
                            @foreach ($messages as $message)
                                <div class="swiper-slide">
                                    <div class="message_area">
                                        <h3>
                                            {{ $message->title }}
                                        </h3>
                                    </div>
                                    <div class="message">
                                        <div class="text">
                                            <p>
                                                {!! \Illuminate\Support\Str::limit($message->content, 200, $end = '...') !!}
                                            </p>
                                            <a href="{{ route('front.cm', $message->title) }}" class="read_more">Read
                                                More</a>
                                        </div>
                                        <div class="cm_img">
                                            <img src="{{ $message->image->getUrl() }}" alt="Chairman">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <!-- Swiper Slider End -->
                </div>
            </div>
        </div>
    </section>
    
    
    
    <section class="expected-key-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="expected-key-area-wraper">
                        <div class="row">
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fas fa-user-nurse"></i></div>
                                <h4 class="ekf-title">Exhibitors</h4>
                                <div class="ekf-count theme-color">{{ $content['exhibitors'] }}+</div>
                            </div>
            
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fas fa-users"></i></div>
                                <h4 class="ekf-title">Visitors</h4>
                                <div class="ekf-count theme-color">{{ number_format($content['visitors']) }}+</div>
                            </div>
            
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fas fa-users"></i></div>
                                <h4 class="ekf-title">Delegates</h4>
                                <div class="ekf-count theme-color">{{ $content['delegates'] }}+</div>
                            </div>
            
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fas fa-store-alt"></i></div>
                                <h4 class="ekf-title">Exhibit Area</h4>
                                <div class="ekf-count theme-color">{{ $content['exhibitArea'] }} sqm</div>
                            </div>
            
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fab fa-microsoft"></i></div>
                                <h4 class="ekf-title">Brands</h4>
                                <div class="ekf-count theme-color">{{ $content['brands'] }}+</div>
                            </div>
            
                            <div class="col-md-2 col-6 ekf-item text-center">
                                <div class="ekf-icon"><i aria-hidden="true" class="fas fa-city"></i></div>
                                <h4 class="ekf-title">Countries</h4>
                                <div class="ekf-count theme-color">{{ $content['countries'] }}+</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    
    <section id="sector_overview">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="text-center py-5 strovr">
                        <h2 class="section-highlight-text d-inline-block">Sector Overview</h2>
                    </div>
                </div>

                {{-- <div class="col-md-12">
                    <div class="over_view_items_one">
                        <div class="row justify-content-center">
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Ceramic
                                        Manufacturers</p>
                                    <div class="no">
                                        70+
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Total Investment
                                        in Billion US$</p>
                                    <div class="no">
                                        1.92
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Investment &
                                        Production Growth
                                        in last 10 years</p>
                                    <div class="no">
                                        150%
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Yearly Domestic
                                        Sale in Million US$ </p>
                                    <div class="no">
                                        804.21
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Yearly Export
                                        in Million US$</p>
                                    <div class="no">
                                        61.09
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Export
                                        Destinations</p>
                                    <div class="no">
                                        50+
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ov_itm">
                                    <p>Ceramic Sector
                                        Contribution to GDP</p>
                                    <div class="no">
                                        0.23%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="production_capacity">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="yp_title">
                                    <h4>Yearly Production
                                        <br>Capacity</h4>
                                </div>
                            </div>
                            <div class="pc_itm_wrp">
                                <div class="row justify-content-center">
                                    <div class="col-md-3">
                                        <div class="pc_itm">
                                            <div class="pc_txt">
                                                <h4>Tableware</h4>
                                                <p>in Million pcs</p>
                                            </div>
                                            <div class="pc_no">
                                                310
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="pc_itm">
                                            <div class="pc_txt">
                                                <h4>Tiles</h4>
                                                <p>in Million sqm</p>
                                            </div>
                                            <div class="pc_no">
                                                244
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="pc_itm">
                                            <div class="pc_txt">
                                                <h4>Sanitaryware</h4>
                                                <p>in Million pcs</p>
                                            </div>
                                            <div class="pc_no">
                                                19
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="pc_itm">
                                            <div class="pc_txt">
                                                <h4>Ceramic Bricks</h4>
                                                <p>in Million pcs</p>
                                            </div>
                                            <div class="pc_no">
                                                103
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/1.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>70+</h4>
                            </div>
                            <div class="ttl">
                                <p>Ceramic Manufacturers</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/2.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>$1.92</h4>
                            </div>
                            <div class="ttl">
                                <p>Total Investment in Billion US$</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/3.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>150%</h4>
                            </div>
                            <div class="ttl">
                                <p>Investment & Production Growth in last 10 years</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/4.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>804.21</h4>
                            </div>
                            <div class="ttl">
                                <p>Yearly Domestic Sale in Million US$</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/5.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>61.09</h4>
                            </div>
                            <div class="ttl">
                                <p>Yearly Export in Million US&</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/6.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>50+</h4>
                            </div>
                            <div class="ttl">
                                <p>Export Destinations</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="sc_over_itm">
                        <div>
                            <div class="ico">
                                <img src="{{ asset('icons/7.svg') }}" alt="">
                            </div>
                            <div class="no_i">
                                <h4>0.23%</h4>
                            </div>
                            <div class="ttl">
                                <p>Ceramic Sector Contribution to GDP</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="yarly_pc">
                        <div class="ypc_title">
                            <h4>Yearly Production <br> Capacity</h4>
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-3">
                                <div class="ypc_item">
                                    <div class="itt">
                                        <p><b>Tableware</b> <br>in Million pcs</br></p>
                                    </div>
                                    <div class="cir_nu">
                                        <span>310</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ypc_item">
                                    <div class="itt">
                                        <p><b>Tiles</b> <br>in Million sqm</br></p>
                                    </div>
                                    <div class="cir_nu">
                                        <span>244</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ypc_item">
                                    <div class="itt">
                                        <p><b>Sanitaryware</b> <br>in Million pcs</br></p>
                                    </div>
                                    <div class="cir_nu">
                                        <span>19</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="ypc_item">
                                    <div class="itt">
                                        <p><b>Ceramic Bricks</b> <br>in Million pcs</br></p>
                                    </div>
                                    <div class="cir_nu">
                                        <span>103</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!--<section id="sd_registration">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-12">-->
    <!--                <div class="text-center pt-4 pb-5">-->
    <!--                    <h2 class="section-highlight-text d-inline-block">Registration</h2>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-4">-->
    <!--                <div class="reg_item">-->
    <!--                    <div class="img_ar">-->
    <!--                        <img src="{{ asset('assets/img/reg/1.jpg') }}" alt="">-->
    <!--                    </div>-->
    <!--                    <div class="text_ar">-->
    <!--                        <h2>FOREIGN VISITORS</h2>-->
    <!--                        <p>TO BE AT CEB 2025</p>-->
    <!--                        <a href="{{route('front.registrationForeignGuest')}}" class="sd_reg_btn">Register Now</a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-4">-->
    <!--                <div class="reg_item">-->
    <!--                    <div class="img_ar">-->
    <!--                        <img src="{{ asset('assets/img/reg/2.jpg') }}" alt="">-->
    <!--                    </div>-->
    <!--                    <div class="text_ar">-->
    <!--                        <h2>VISITORS</h2>-->
    <!--                        <p>TO VISIT CEB 2025</p>-->
    <!--                        <a href="/registration" class="sd_reg_btn">Register Now</a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-4">-->
    <!--                <div class="reg_item">-->
    <!--                    <div class="img_ar">-->
    <!--                        <img src="{{ asset('assets/img/reg/3.jpg') }}" alt="">-->
    <!--                    </div>-->
    <!--                    <div class="text_ar">-->
    <!--                        <h2>SEMINAR</h2>-->
    <!--                        <p>TO ATTEND SEMINAR</p>-->
    <!--                        <a href="https://ceramicexpobd.com/seminar-topic" class="sd_reg_btn">Register Now</a>-->
                            <!--<a href="/registration" class="sd_reg_btn">Register Now</a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <section id="yt_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="expo-intro-vide">
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="{{ $content['videoLink'] }}&autoplay=1&mute=1"
                                title="YouTube video player"
                                frameborder="0"
                                allow="autoplay; accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Subscribtion S -->
    {{-- <section class="subscribtion-area" style="background-image: url('assets/img/subscribe-bg.png');">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5">
                    <div class="subscribtion-icon-text-wrap">
                        <div class="subscribtion-icon"><i class="fas fa-envelope-open-text"></i></div>
                        <h3 class="subscribtion-text mb-0">Subscribe and keep in touch with our news!</h3>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="subscribtion-form-wrap mt-4 mt-lg-0">
                        <form action="{{ route('home.subscribe') }}" method="POST">
                            @csrf
                            @method('POST')
                            <div class="input-group">
                                <input type="email" name="email" placeholder="Email" class="form-control p-3">
                                <button type="submit" class="btn btn-primary p-3">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- Subscribtion E -->

    <!-- Expected Key Figures S -->
    {{-- <section class="expected-key-top-area">
        <div class="container text-center">
            <h2 class="section-highlight-text d-inline-block">Expected Key Figures</h2>
        </div>
    </section>
     --}}
    <!-- Expected Key Figures E -->

    <!-- Valued Sponsors S -->
    <!--<section class="valued-sponsors-area">-->
        <!--<div class="container text-center py-5">-->
        <!--    <h2 class="section-highlight-text d-inline-block">Valued Sponsors</h2>-->
        <!--</div>-->

        <!--<div class="container pb-5">-->
        <!--    <div class="valued-sponsors-card">-->
                <!-- PRINCIPAL SPONSOR S -->
                
                <!--<div class="principal-sponsor-card px-2 px-md-4 py-4">-->
                <!--    <h3 class="psc-title text-center text-black">PRINCIPAL SPONSOR</h3>-->

                <!--    <div class="prs-card">-->
                <!--        @if (isset($sponsors['principal']))-->
                <!--            @foreach ($sponsors['principal'] as $sponsor)-->
                <!--                <a href="{{ ($sponsor->link) ?? 'javascrip:void(0)' }}">-->
                <!--                    <img src="{{ $sponsor->getImageAttribute()->url }}" alt="{{ $sponsor->title }}"-->
                <!--                    class="img-fluid">-->
                <!--                </a>-->
                <!--            @endforeach-->
                <!--        @endif-->
                <!--    </div>-->


                <!--</div>-->
                
                <!-- PRINCIPAL SPONSOR E -->

                <!-- PLATINUM SPONSOR S -->
                
                <!--<div class="principal-sponsor-card px-2 px-md-4 py-4">-->
                <!--    <h3 class="psc-title text-center text-black">PLATINUM SPONSOR</h3>-->

                <!--    <ul class="pts-item-list p-0">-->
                <!--        @if (isset($sponsors['platinum']))-->
                <!--            @foreach ($sponsors['platinum'] as $sponsor)-->
                <!--                <li>-->
                <!--                    <div class="pts-card">-->
                <!--                        <a href="{{ ($sponsor->link) ?? 'javascrip:void(0)' }}">-->
                <!--                            <img src="{{ $sponsor->getImageAttribute()->url }}" alt="{{ $sponsor->title }}"-->
                <!--                            class="img-fluid">-->
                <!--                        </a>-->
                <!--                    </div>-->
                <!--                </li>-->
                <!--            @endforeach-->
                <!--        @endif-->
                <!--    </ul>-->
                <!--</div>-->
                
                <!-- PLATINUM SPONSOR E -->

                <!-- GOLD-SPONSOR S -->
                
                <!--<div class="principal-sponsor-card px-2 px-md-4 py-4">-->
                <!--    <h3 class="psc-title text-center text-black">GOLD-SPONSOR</h3>-->

                <!--    <ul class="gold-item-list p-0">-->
                <!--        @if (isset($sponsors['gold']))-->
                <!--            @foreach ($sponsors['gold'] as $sponsor)-->
                <!--                <li>-->
                <!--                    <div class="pts-card">-->
                <!--                        <a href="{{ ($sponsor->link) ?? 'javascrip:void(0)' }}">-->
                <!--                            <img src="{{ $sponsor->getImageAttribute()->url }}" alt="{{ $sponsor->title }}"-->
                <!--                            class="img-fluid">-->
                <!--                        </a>-->
                <!--                    </div>-->
                <!--                </li>-->
                <!--            @endforeach-->
                <!--        @endif-->
                <!--    </ul>-->
                <!--</div>-->
                
                <!-- GOLD-SPONSOR E -->
        <!--    </div>-->
        <!--</div>-->

        <!-- Start -->
        <!--<div class="local_int_exp">-->
        <!--    <div class="container">-->
        <!--        <div class="row">-->
        <!--            <div class="col-md-12">-->
                         <!-- Local Exhibitors S -->
                            <!--<div class="local-exhibitors-wrap py-5">-->
                            <!--    <div class="container text-center">-->
                            <!--        <h2 class="section-highlight-text d-inline-block mb-5">Exhibitors from Bangladesh</h2>-->

                            <!--        <div class="swiper local-exhibitors-slider">-->
                            <!--            <div class="swiper-wrapper sd_slider_area">-->
                            <!--                @foreach ($exhibitorsLocals as $local)-->
                            <!--                    <div class="swiper-slide">-->
                            <!--                        <a href="{{ ($local->link) ?? 'javascrip:void(0)' }}">-->
                            <!--                             <img src="{{ $local->image->getUrl() }}" class="img-fluid"-->
                            <!--                            alt="{{ $local->title ?? '' }}">-->
                                                       
                            <!--                        </a>-->
                            <!--                    </div>-->
                            <!--                @endforeach-->
                            <!--            </div>-->
                            <!--            <div class="swiper-button-next"></div>-->
                            <!--            <div class="swiper-button-prev"></div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!-- Local Exhibitors E -->

                        <!-- International Exhibitors S -->
                        <!--<div class="international-exhibitors-wrap pb-5 mt-4">-->
                        <!--    <div class="container text-center">-->
                        <!--        <h2 class="section-highlight-text d-inline-block mb-5">International Exhibitors</h2>-->

                        <!--        <div class="swiper international-exhibitors-slider">-->
                        <!--            <div class="swiper-wrapper sd_slider_area">-->

                        <!--                @foreach ($exhibitorsInternationals as $international)-->
                        <!--                    <div class="swiper-slide">-->
                        <!--                        <a href="{{ ($international->link) ?? 'javascrip:void(0)' }}">-->
                        <!--                            <img src="{{ $international->image->getUrl() }}" class="img-fluid"-->
                        <!--                            alt="{{ $international->title ?? '' }}">-->
                        <!--                        </a>-->
                        <!--                    </div>-->
                        <!--                @endforeach-->
                        <!--            </div>-->
                        <!--            <div class="swiper-button-next"></div>-->
                        <!--            <div class="swiper-button-prev"></div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!-- International Exhibitors E -->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <!-- End -->
        <div class="sd_video_two_row">
            <div class="container">
                <div class="row">
                    @foreach ($videos as $v)
                        <div class="col-md-6">
                            <div class="expo-intro-vide p-0 mb-2">
                                <div class="ratio ratio-16x9">
                                    <iframe src="{{ $v->link }}" title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-md-12">
                        <div class="view_more_btn">
                            <a href="{{ route('front.videos') }}" class="view_more">View More</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- International Associated Events S -->
        <div class="international-events-wrap py-5">
            <div class="container text-center">
                <h2 class="section-highlight-text d-inline-block mb-5">International Associated Events</h2>

                <div class="swiper international-associated-slider">
                    <div class="swiper-wrapper sd_slider_area">
                        @foreach ($associatedEvents as $associatedEvent)
                            <div class="swiper-slide">
                                <a href="{{ ($associatedEvent->link) ?? 'javascrip:void(0)' }}">
                                    <img src="{{ $associatedEvent->image->getUrl() }}" class="img-fluid sd_max_unset" style="background-color: rgb(231, 226, 226); padding: 10px;"
                                    alt="{{ $associatedEvent->title ?? '' }}">
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
        <!-- International Associated Events E -->

    </section>
    <!-- Valued Sponsors E -->

    @php
        $count = $partnersAssociates->count();
    @endphp
    
    <section id="parter_asso">
        <div class="local_int_exp pt-0">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
    
                        <div class="local-exhibitors-wrap py-5">
                            <div class="container text-center">
                                <h2 class="section-highlight-text d-inline-block mb-4">
                                    Partners & Associates
                                </h2>
    
                                <div class="swiper local-exhibitors-slider {{ $count <= 6 ? 'no-slider' : '' }}">
                                    <div class="swiper-wrapper sd_slider_area">
    
                                        @foreach ($partnersAssociates as $pa)
                                            <div class="swiper-slide">
                                                <a href="{{ $pa->link ?? 'javascript:void(0)' }}">
                                                    <img src="{{ $pa->image->getUrl() }}"
                                                         class="img-fluid"
                                                         alt="{{ $pa->title ?? '' }}">
                                                </a>
                                            </div>
                                        @endforeach
    
                                    </div>
    
                                    {{-- arrows only when needed --}}
                                    @if ($count > 6)
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    @endif
                                </div>
    
                            </div>
                        </div>
    
                    </div>
                </div>
            </div>
        </div>
    </section>


 <!--international_agent start -->

    <!--<section id="international_agent" style="padding-top: 0px !important;">-->
    <!--    <div class="hero"></div>-->
    <!--    <div class="text-center mb-5 heading">-->
    <!--        <h2 style="color:white; font-size:32px; font-weight:bold;">Contact With International Agent</h2>-->
    <!--    </div>-->
    <!--    <div class="main container">-->
    <!--        <div class="row justify-content-between">-->
    <!--            <div class="col-12 col-md-5 col-lg-3 mb-4">-->
    <!--                <div class="card custom-card">-->
    <!--                    <div class="card-content">-->
    <!--                        <img src="{{ asset('assets/img/ia-3.png') }}" alt="" class="img-fluid">-->
    <!--                        <div class="agent-country bg-danger text-white text-center py-2">-->
    <!--                            EUROPEAN UNION-->
    <!--                        </div>-->
    <!--                        <div class="mt-3" style="text-align: left;">-->
    <!--                            <h5>Ms. Antonella Tantillo</h5>-->
    <!--                            <p>-->
    <!--                                <span style="font-weight: bold;">-->
    <!--                                    Project Manager <br>-->
    <!--                                </span>-->
    <!--                                Phone: +39 059 7133314 <br>-->
    <!--                                Email: <span-->
    <!--                                    style="text-decoration: underline; color: blue;">a.tantillo@acimac.it</span> <br>-->
    <!--                                S.A.L.A. srl (ACIMAC)-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-12 col-md-5 col-lg-3 mb-4">-->
    <!--                <div class="card custom-card">-->
    <!--                    <div class="card-content">-->
    <!--                        <img src="{{ asset('assets/img/ia-1.png') }}" alt="" class="img-fluid">-->
    <!--                        <div class="agent-country bg-danger text-white text-center py-2">-->
    <!--                            INDIA-->
    <!--                        </div>-->
    <!--                        <div class="mt-3" style="text-align: left;">-->

    <!--                            <h5>Ms. Harshal Gadda</h5>-->
    <!--                            <p>-->
    <!--                                <span style="font-weight: bold;">-->
    <!--                                    Business Director - Outbound <br>-->
    <!--                                </span>-->
    <!--                                Phone: +91 22 4255 4705 <br>-->
    <!--                                Email: <span style="text-decoration: underline; color: blue;">-->
    <!--                                    harshal.gadda@mm-india.in</span> <br>-->
    <!--                                Messe Muenchen India Pvt. Ltd. <br>-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-12 col-md-5 col-lg-3 mb-4">-->
    <!--                <div class="card custom-card">-->
    <!--                    <div class="card-content">-->
    <!--                        <img src="{{ asset('assets/img/ia-2.png') }}" alt="" class="img-fluid">-->
    <!--                        <div class="agent-country bg-danger text-white text-center py-2">-->
    <!--                            CHINA-->
    <!--                        </div>-->
    <!--                        <div class="mt-3" style="text-align: left;">-->

    <!--                            <h5>Mr. Ken Wong</h5>-->
    <!--                            <p>-->
    <!--                                <span style="font-weight: bold;">-->
    <!--                                    General Manager-->
    <!--                                    <br>-->
    <!--                                </span>-->
    <!--                                Phone: +86 755 8663 5807 <br>-->
    <!--                                Email: <span style="text-decoration: underline; color: blue;">ken@unifair.com-->
    <!--                                </span><br>-->
    <!--                                Unifair Exhibition Service Co., Ltd.-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
     <!--international_agent End -->

    <!-- Modal -->
{{-- <div class="modal fade" id="announchModal" tabindex="-1" aria-labelledby="announchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-body pos_relatives">
            <div class="modal_close" data-bs-dismiss="modal">
                <i class="fa fa-times" aria-hidden="true"></i>
            </div>
          <img src="{{ asset('assets/img/pop-up-msg.jpg') }}" alt="" class="w-100">
        </div>
      </div>
    </div>
  </div> --}}
  
   <style>
   .no-slider .swiper-wrapper {
    justify-content: center;
}

.no-slider .swiper-slide {
    width: auto !important;
}
        .hero {
            background-color: #c9212a;
            width: 100%;
            height: 250px;
        }

        .custom-card {
            margin: 0 auto;
            margin-top: -120px;
            /* border-radius: 28px; */
            background-color: transparent;
            text-align: center;
            border: none;
        }

        .heading {
            width: 100%;
            margin-top: -180px;
            position: absolute;
        }

        .card-content {
            /* border-radius: 16px; */
            /* background-color: transparent; */
            min-height: 250px;
            position: relative;
            z-index: 0;
        }

        .card-content img {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        /* Tablet (max-width: 992px) */
        @media (max-width: 992px) {
            .custom-card {
                margin-top: 0;
            }
        }

        /* Mobile (max-width: 576px) */
        @media (max-width: 576px) {
            .custom-card {
                margin-top: 0;
            }
        }
    </style>

@endsection