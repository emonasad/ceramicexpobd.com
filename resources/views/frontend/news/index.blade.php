@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">
                    @if (request()->type == 'electronic-media')
                        Electronic Media
                    @endif
                    @if (request()->type == 'print-media')
                        Print Media
                    @endif
                </h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">

                    @foreach ($news as $news)
                        <div class="col-6 col-md-4 mb-4">
                            <a class="d-block w-100 h-100 gallery-item-card" href="{{ $news->image->getUrl() }}"
                                data-fancybox="media-gallery">
                                <img class="w-100 h-100 img-fluid" alt="Panning picture #1"
                                    src="{{ $news->image->getUrl() }}">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    </main>
@endsection
