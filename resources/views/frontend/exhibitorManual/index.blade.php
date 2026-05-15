@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $exhibitorManual->name }}</h1>
            </div>
        </section>

        <section class="page-content-area py-5">
            <div class="container text-center">
                <a target="_blank"
                    href="{{ route('front.exhibitorManual.pdf', ['id' => $exhibitorManual->id]) }}?t={{ time() }}"
                    class="btn btn-danger px-4 px-sm-5 py-3 rounded-pill">
                    <span class="btn-text">Download Manual</span>
                    <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>
                </a>
            </div>
        </section>

        <section class="page-content-area bg-white">
            <div class="container">
                <p style="font-size: 18px;">
                    {!! $exhibitorManual->description !!}
                </p>
            </div>
        </section>
    </main>
@endsection
