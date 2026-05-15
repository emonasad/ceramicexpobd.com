@extends('layouts.frontend')
@section('content')

@php
    $speakers = [
        1 => [
            'image' => asset('assets/img/speaker1.jpg'),
            'name' => 'Engr. Toufiq Rahman',
            'position' => 'Assistant Director',
            'org' => 'Sustainable and Renewable Energy Development Authority (SREDA)',
        ],
        2 => [
            'image' => asset('assets/img/speaker2.jpg'),
            'name' => 'Dr. Aditi Shams',
            'position' => 'Associate Professor',
            'org' => 'Department of International Business, University of Dhaka',
        ],
        3 => [
            'image' => asset('assets/img/speaker3.jpg'),
            'name' => 'Mr. Hari Pada Das',
            'position' => 'TVET',
            'org' => 'Institutional Strengthening Expert',
        ],
    ];
@endphp

<main>

    <section class="page-title-area">
        <div class="container">
            <h1 class="page-title text-center">Seminar</h1>
        </div>
    </section>

    <section class="page-content-area py-5">
        <div class="container">
             <div style="padding-top:110px; padding-bottom:110px;">
                    <p style="text-align:center; font-weight:bold; font-size:30px;">Coming Soon</p>
                    
                </div>
<!--            <div class="row">-->

<!--                @php $i = 0; @endphp-->
<!--                @forelse ($seminarTopics as $seminarTopic)-->
<!--                    @php $i++; @endphp-->

<!--                    <div class="col-md-6 col-lg-4">-->
<!--                        <div class="seminar-card text-center">-->

<!--                            <div class="speaker-img">-->
<!--                                <img src="{{ $speakers[$i]['image'] }}" alt="speaker">-->
<!--                            </div>-->

<!--                            <div class="counter">{{ $i }}</div>-->

<!--                            <div class="seminar-card-body">-->

<!--                                <h5 class="fw-bold seminar-title">-->
<!--                                    {{ $seminarTopic->title }}-->
<!--                                </h5>-->

<!--                                <p class="seminar-date">{{ $seminarTopic->date }}</p>-->
<!--                                <p class="seminar-time">{{ $seminarTopic->time }}</p>-->
                                
<!--                                <div class="speaker-info mt-3">-->
<!--                                    <h5 class="speaker-label">Keynote Speaker</h5>-->
                                
<!--                                    <div class="speaker-details">-->
<!--                                        <p class="speaker-name">{{ $speakers[$i]['name'] }}</p>-->
<!--                                        <p class="speaker-position">{{ $speakers[$i]['position'] }}</p>-->
<!--                                        <p class="speaker-org">{{ $speakers[$i]['org'] }}</p>-->
<!--                                    </div>-->
<!--                                </div>-->


                               
<!--                                <a href="{{ $seminarTopic->status == 'Active' ? route('front.registration.seminar', ['topic' => $seminarTopic->title]) : '#' }}"-->
<!--   class="btn seminar-btn {{ $seminarTopic->status != 'Active' ? 'disabled' : '' }}"-->
<!--   {{ $seminarTopic->status != 'Active' ? 'aria-disabled=true tabindex=-1' : '' }}>-->
<!--    Register Now-->
<!--</a>-->


<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->

<!--                @empty-->
<!--                    <div class="col-md-12 text-center">-->
<!--                        <p class="text-danger page-title">coming soon</p>-->
<!--                    </div>-->
<!--                @endforelse-->
<!--            </div>-->
        </div>
    </section>

</main>

@endsection


@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
<style>

    .seminar-card {
    background: #fff;
    border-radius: 22px;
    padding: 20px;
    position: relative;
    margin-top: 50px;
    margin-bottom: 60px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.07);
    transition: 0.3s ease;
}

.seminar-card:hover {
    transform: translateY(-6px);
}

/* Speaker image (top side) */
.speaker-img {
    width: 150px;
    height: 150px;
    overflow: hidden;
    border-radius: 10px;
    margin: 0 auto;
    margin-top: -80px;
    border: 5px solid #eae5d2;
    background: #fff;
}

.speaker-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Counter */
.counter {
    width: 55px;
    height: 55px;
    background: #cb372b;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
    margin: 0 auto;
    margin-top: 0px;
    border: 6px solid #eae5d2;
}

/* Card Body */
.seminar-card-body {
    margin-top: 10px;
}

.seminar-title {
    color: #cb372b;
    font-size: 17px;
    min-height: 50px;
}

.seminar-date,
.seminar-time {
    color: #222;
    font-size: 14px;
    margin-bottom: 3px;
}

/* Button */
.seminar-btn {
    border-radius: 25px;
    font-weight: 600;
    padding: 8px 20px;
    border: 2px solid #cb372b;
    color: #cb372b;
    background: transparent;
    margin-top: 10px;
    transition: 0.3s;
}

.seminar-btn:hover {
    background: #cb372b;
    color: #fff;
}

.speaker-info {
    margin-top: 20px;
}

.speaker-label {
    color: #cb372b;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 5px;
}

.speaker-details p {
    margin: 0;
    padding: 0;
    line-height: 1.4;
    font-size: 14px;
    color: #333;
}

/* Name bold */
.speaker-name {
    font-size: 16px;
    font-weight: 600;
}

/* Position italic & subtle */
.speaker-position {
    font-style: italic;
    font-size: 14px;
}

/* Organization smaller */
.speaker-org {
    font-size: 13px;
    color: #555;
    margin-top: 3px;
}


</style>
@endpush
