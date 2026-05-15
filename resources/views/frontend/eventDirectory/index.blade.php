@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $eventDirectory->name }} {{ $eventDirectory->event_year }}</h1>
            </div>
        </section>

        <section class="page-content-area py-5">
            <div class="container text-center">
                {{-- <p class="mb-4 fw-bold">Event Directory {{ $eventDirectory->event_year }}</p> --}}
                <a target="_blank" href="{{ route('front.eventDirectory.pdf', ['id' => $eventDirectory->id]) }}?t={{ time() }}"
                    class="btn btn-danger px-4 px-sm-5 py-3 rounded-pill">
                    <span class="btn-text">Download Event Directory</span>
                    <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>
                </a>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container">
                @php
                    $images = $eventDirectory->getMedia('image');
                @endphp
                @if ($images->count())
                    <div class="single-slider swiper">
                        <div class="swiper-wrapper">
                            @foreach ($images as $image)
                                <div class="swiper-slide">
                                    <img src="{{ $image->getUrl() }}"
                                        alt="Event Directory {{ $eventDirectory->event_year }} Slider">
                                </div>
                            @endforeach
                        </div>

                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection
