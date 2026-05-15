@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $venue->name }}</h1>
            </div>
        </section>
        <section class="page-content-area py-5">
            <div class="container">
                <a class="h-100 w-100 d-block cursor-pointer" data-src="{{ $venue->image->getUrl() }}" data-fancybox>
                    <img src="{{ $venue->image->getUrl() }}" alt="EXPO" class="img-fluid">
                </a>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container text-left">
                <div class="table-responsive venueTable">
                    {!! $venue->description !!}
                </div>
            </div>
            
        </section>
        
        <section class="page-content-area">
            <div class="container map-card bg-white p-3 rounded">
                    <iframe
                        src="https://maps.google.com/maps?hl=en&amp;q=International Convention City Bashundhara&amp;t=&amp;z=18&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"
                        height="400" style="border:0;width:100%" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
        </section>
        
    </main>
@endsection

@push('css')
    <style>
        .venueTable table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #dee2e6;
        }

        .venueTable th:first-child {
            width: 20%;
        }

        .venueTable th,
        .venueTable td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .venueTable .table tbody tr td:first-child::before {
            font-family: 'Font Awesome 6 Free';
            content: "\f0a4";
            margin-right: 5px;
        }
    </style>
@endpush
