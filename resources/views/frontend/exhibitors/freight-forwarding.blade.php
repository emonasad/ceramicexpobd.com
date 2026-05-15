@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Freight Forwarding</h1>
            </div>
        </section>
        <section class="page-content-area py-5">
            <div class="container">
                <a class="h-100 w-100 d-block cursor-pointer" data-src="{{asset('assets/img/exhibitors-list/ff.jpg')}}" data-fancybox>
                    <img src="{{asset('assets/img/exhibitors-list/ff.jpg')}}" alt="EXPO" class="img-fluid">
                </a>
            </div>
        </section>
        
        <section class="page-content-area py-5">
            <div class="container text-center" bis_skin_checked="1">
                <a target="_blank" href="https://ceramicexpobd.com/storage/1/Vendors for Freight Forwarding CEB 2025.pdf" class="btn btn-danger px-4 px-sm-5 py-3 rounded-pill">
                    <span class="btn-text">Download Freight Forwarding</span>
                    <i aria-hidden="true" class="far fa-arrow-alt-circle-down"></i>
                </a>
            </div>
        </section>
    </main>
@endsection
