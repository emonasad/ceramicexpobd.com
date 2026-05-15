@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">{{ $events->title }}</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container @if (request()->slug == 'about-event') aboutTable @endif">
                {!! $events->description !!}
            </div>
        </section>

        @if (request()->slug == 'about-event')
            <section class="valued-sponsors-area" style="background-image: url({{ asset('assets/img/05-scaled.jpg') }});">
                <div class="container text-center py-5">
                    <h2 class="section-highlight-text d-inline-block">Valued Sponsors 2025</h2>
                </div>

                @php
                    $principalSponsors = \App\Models\Sponsor::where('category', 'principal')
                        ->with(['media'])
                        ->orderBy('created_at', 'desc')
                        ->take(1)
                        ->get();
                    $platinumSponsors = \App\Models\Sponsor::where('category', 'platinum')
                        ->with(['media'])
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
                    $goldSponsors = \App\Models\Sponsor::where('category', 'gold')
                        ->with(['media'])
                        ->orderBy('created_at', 'desc')
                        ->take(4)
                        ->get();
                    $sponsors = [
                        'principal' => $principalSponsors,
                        'platinum' => $platinumSponsors,
                        'gold' => $goldSponsors,
                    ];
                @endphp

                <div class="container pb-5">
                    <div class="valued-sponsors-card">
                        <!-- PRINCIPAL SPONSOR S -->
                        <div class="principal-sponsor-card p-4">
                            <h3 class="psc-title text-center text-black">PRINCIPAL SPONSOR</h3>

                            <div class="prs-card">
                                @if (isset($sponsors['principal']))
                                    @foreach ($sponsors['principal'] as $sponsor)
                                        <img src="{{ $sponsor->getImageAttribute()->url }}" alt="{{ $sponsor->title }}"
                                            class="img-fluid">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <!-- PRINCIPAL SPONSOR E -->

                        <!-- PLATINUM SPONSOR S -->
                        <div class="principal-sponsor-card p-4">
                            <h3 class="psc-title text-center text-black">PLATINUM SPONSOR</h3>

                            <ul class="pts-item-list ps-0">
                                @if (isset($sponsors['platinum']))
                                    @foreach ($sponsors['platinum'] as $sponsor)
                                        <li>
                                            <div class="pts-card">
                                                <img src="{{ $sponsor->getImageAttribute()->url }}"
                                                    alt="{{ $sponsor->title }}" class="img-fluid">
                                            </div>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <!-- PLATINUM SPONSOR E -->

                        <!-- GOLD-SPONSOR S -->
                        <div class="principal-sponsor-card p-4">
                            <h3 class="psc-title text-center text-black">GOLD-SPONSOR</h3>

                            <ul class="gold-item-list ps-0">
                                @if (isset($sponsors['gold']))
                                    @foreach ($sponsors['gold'] as $sponsor)
                                        <li>
                                            <div class="pts-card">
                                                <img src="{{ $sponsor->getImageAttribute()->url }}"
                                                    alt="{{ $sponsor->title }}" class="img-fluid">
                                            </div>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <!-- GOLD-SPONSOR E -->
                    </div>
                </div>
            </section>
        @endif

    </main>
@endsection

@push('css')
    @if (request()->slug == 'about-event')
        <style>
            .aboutTable table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #dee2e6;
            }

            .aboutTable th:first-child {
                width: 20%;
            }

            .aboutTable th,
            .aboutTable td {
                padding: 8px;
                text-align: left;
                border-bottom: 1px solid #dee2e6;
                /* border-bottom: 1px solid #dee2e6; */
            }
        </style>
    @endif
@endpush
