@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Photo Gallery {{ $gallery->event_year }}</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">
                    @forelse ($subcategories as $subcategory)
                        @php
                            $previewImage = $subcategory->getFirstMediaUrl('cover_image') ?: $subcategory->getFirstMediaUrl('image');
                            $imageCount = $subcategory->getMedia('image')->count();
                        @endphp
                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <a class="d-block  text-decoration-none"
                                href="{{ route('front.gallery.subcategory', ['year' => $gallery->event_year, 'slug' => $subcategory->slug]) }}">
                                <div class="gallery-item-card  p-3 p-md-2 bg-white">
                                    @if ($previewImage)
                                        <img class="w-100 img-fluid mb-3" alt="{{ $subcategory->title }}"
                                            src="{{ $previewImage }}" >
                                    @else
                                        <div class="d-flex align-items-center justify-content-center bg-light mb-3"
                                            style="height: 260px;">
                                            <span class="text-muted">No image uploaded</span>
                                        </div>
                                    @endif

                                    <div class="px-2 pb-2">
                                        <h4 class="mb-2 text-dark">{{ $subcategory->title }}</h4>
                                        <p class="mb-0 text-muted">{{ $imageCount }} images</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                এই year এর জন্য এখনো কোন subcategory add করা হয়নি।
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
