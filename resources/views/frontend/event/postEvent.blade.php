@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">
                    {{ $post->title }}
                </h1>
            </div>
        </section>

        @if (!empty($post->postevent_pdf))
            <section class="page-content-area py-5">
                <div class="container text-center">
                    <a target="_blank" href="{{ route('front.postEvent.pdf', ['id' => $post->id]) }}?t={{ time() }}"
                        class="btn btn-primary px-4 px-sm-5 py-3 rounded-pill">
                        <span class="btn-text">Download Report</span>
                        <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>
                    </a>
                </div>
            </section>
        @endif

        <section class="py-5 bg-white">
            <div class="container">
                <div class="single-slider swiper">
                    <div class="swiper-wrapper">

                        @foreach ($post->media as $item)
                            <div class="swiper-slide">
                                <img src="{{ $item->getUrl() }}" alt="Slider">
                            </div>
                        @endforeach

                    </div>

                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </section>

    </main>
@endsection
