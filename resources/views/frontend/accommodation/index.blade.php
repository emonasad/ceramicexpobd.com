@extends('layouts.frontend')
@section('content')
    <main>
<section class="page-title-area">
    <div class="container">
        <h1 class="page-title text-center">Accommodation Partners</h1>
    </div>
    
</section>

<div class="container" style="padding-top:150px; padding-bottom:150px;">
                    <p style="text-align:center; font-weight:bold; font-size:30px;">Coming Soon</p>
                    
                </div>

<!--<section class="page-content-area">-->
<!--    <div class="container py-4">-->
<!--        <div class="row justify-content-center">-->
<!--            @forelse ($hospitalities as $hospitality)-->
<!--                <div class="col-md-6 col-lg-3 justify-content-center ">-->
<!--                    <div class="seminar_speaker text-center">-->
<!--                        <a href="{{ $hospitality->link ?? '#' }}" target="_blank">-->
<!--                            <div class="speaker_image"-->
<!--                                style="background-image: url('{{ $hospitality->image->getUrl() }}');">-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            @empty-->
<!--                <div class="col-md-12">-->
<!--                    <p class="text-danger page-title text-center">Coming soon</p>-->
<!--                </div>-->
<!--            @endforelse-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="page-title-area">-->
<!--    <div class="container">-->
<!--        <h1 class="page-title text-center">Accommodation Partners</h1>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="page-content-area">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            @forelse ($accommodations as $index => $accommodation)-->
<!--                @if($loop->remaining == 3)-->
<!--                    <div class="col-12">-->
<!--                        <div class="row justify-content-center">-->
<!--                @endif-->

<!--                <div class="col-md-6 col-lg-3">-->
<!--                    <div class="seminar_speaker text-center">-->
<!--                        <a href="{{ $accommodation->link ?? '#' }}" target="_blank">-->
<!--                            <div class="speaker_image"-->
<!--                                 style="background-image: url('{{ $accommodation->image->getUrl() }}')">-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                </div>-->

<!--                @if($loop->last)-->
<!--                        </div>-->
<!--                    </div>-->
<!--                @endif-->
<!--            @empty-->
<!--                <div class="col-md-12">-->
<!--                    <p class="text-danger page-title text-center">Coming soon</p>-->
<!--                </div>-->
<!--            @endforelse-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->



        <!--<section class="page-content-area">-->
        <!--    <div class="container">-->
        <!--        <div class="row">-->
        <!--            @forelse ($accommodations as $accommodation)-->
        <!--                <div class="col-md-6 col-lg-3">-->
        <!--                    <div class="seminar_speaker text-center">-->
        <!--                        <div class="speaker_image"-->
        <!--                            style="background-image: url('{{ $accommodation->image->getUrl() }}')">-->
        <!--                        </div>-->
                                <!--</div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            @empty-->
        <!--                <div class="col-md-12">-->
        <!--                    <p class="text-danger page-title text-center">Coming soon</p>-->
        <!--                </div>-->
        <!--            @endforelse-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        
        <!--<section class="page-content-area py-5">-->
        <!--    <div class="container text-center" bis_skin_checked="1">-->
        <!--        <a target="_blank" href="https://ceramicexpobd.com/storage/1/Accommodation Partners.pdf" class="btn btn-danger px-4 px-sm-5 py-3 rounded-pill">-->
        <!--            <span class="btn-text">Download for special offer</span>-->
        <!--            <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>-->
        <!--        </a>-->
        <!--    </div>-->
        <!--</section>-->
        
        
    </main>
@endsection
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@endpush
