@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $gallery->parent->event_year ?? $gallery->event_year }} - {{ $gallery->title }}</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="mb-4">
                    <a href="{{ route('front.gallery', $gallery->parent->event_year ?? $gallery->event_year) }}"
                        class="btn btn-outline-secondary">
                        Back To {{ $gallery->parent->event_year ?? $gallery->event_year }}
                    </a>
                </div>

                <div class="row">
                    @forelse ($mediaItems as $media)
                        <div class="col-6 col-md-4 mb-4">
                            <a class="d-block w-100 h-100 gallery-item-card preview-gallery p-3 p-md-2 bg-white"
                                href="{{ $media->getUrl() }}" data-fancybox="gallery-{{ $gallery->slug }}">
                                <img class="w-100 h-100 img-fluid" alt="{{ $gallery->title }}" src="{{ $media->getUrl() }}">
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                এই subcategory-তে এখনো কোন image upload করা হয়নি।
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-center">
                            {{ $mediaItems->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
