@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $title }}</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">
                    @forelse ($videos as $v)
                        <div class="col-md-6">
                            <div class="expo-intro-vide mb-3 p-0">
                                <div class="ratio ratio-16x9">
                                    <iframe src="{{ $v->link }}" title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12">
                            <p class="text-danger">No Data Found!</p>
                        </div>
                    @endforelse
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-center mt-4">
                            {{ $videos->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@endpush
