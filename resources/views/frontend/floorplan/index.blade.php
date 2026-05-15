@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $floorplan->name }}</h1>
            </div>
        </section>

        <section class="page-content-area py-5">
            <div class="container text-center">
                <a target="_blank" href="{{ route('front.floorplan.pdf', ['id' => $floorplan->id]) }}?t={{ time() }}"
                    class="btn btn-danger px-4 px-sm-5 py-3 rounded-pill">
                    <span class="btn-text">Download Floor Plan</span>
                    <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>
                </a>
            </div>
        </section>

        <section class="page-content-area bg-white">
            <div class="container">
                <div class="row col-sm-6 col-md-12 mb-4
            ">
                    <div class="bg-white shadow bg-body rounded p-0">
                        <a class="h-100 w-100 d-block cursor-pointer" data-src="{{ $floorplan->image->getUrl() }}"
                            data-fancybox>
                            <img class="img-fluid w-100 rounded" src="{{ $floorplan->image->getUrl() }}"
                                alt="{{ $floorplan->name }}">
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
