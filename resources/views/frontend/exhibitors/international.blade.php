@extends('layouts.frontend')
@section('content')

<style>
    .img-fluid, .img-thumbnail {
    height: auto;
    max-width: 100px;
}

@media (max-width: 576px) { /* Mobile devices */
    .img-fluid,
    .img-thumbnail {
        max-width: 100%;
    }
}
.custom-img {
            width: 100%;      /* grid column er full width */
            height: auto;    /* fixed height jodi chao */
            object-fit: contain; /* image crop na kore thik thakbe */
            border-radius: 6px;  /* optional */
            /* padding: 1px;     image er vitore gap */
            /*padding: 5px;*/
            margin: 5px 0px 5px 0px;
            /* border: 1px solid red; */
        }
</style>
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Foreign</h1>
            </div>
        </section>

        <!--<section class="page-content-area">-->
        <!--    <div class="container">-->
        <!--        <div class="table-responsives">-->
        <!--            <table class="table border border-light cxp-table">-->
        <!--                <thead>-->
        <!--                    <tr>-->
        <!--                        <th class="text-center border border-light" width="99">SL</th>-->
        <!--                        <th class="text-center border border-light" width="167">Logo </th>-->
        <!--                        <th class="text-center border border-light" width="270">Company Name</th>-->
        <!--                    </tr>-->
        <!--                </thead>-->
        <!--                <tbody>-->
        <!--                    @php $i = 0 @endphp-->
        <!--                    @foreach ($exhibitors as $exhibitor)-->
        <!--                        @php $i++ @endphp-->
        <!--                        <tr>-->
        <!--                            <td class="text-center align-middle border border-light">-->
        <!--                                <strong>{{ $i }}.</strong>-->
        <!--                            </td>-->
        <!--                            <td class="text-center align-middle border border-light">-->
        <!--                                <a href="{{ ($exhibitor->link) ?? 'javascrip:void(0)' }}">-->
        <!--                                    <img class="img-fluid" src="{{ $exhibitor->image->getUrl() }}" />-->
        <!--                                </a>-->
        <!--                            </td>-->
        <!--                            <td class="text-center align-middle border border-light">-->
        <!--                                <strong>{{ $exhibitor->title }}</strong>-->
        <!--                            </td>-->
        <!--                        </tr>-->
        <!--                    @endforeach-->
        <!--                </tbody>-->
        <!--            </table>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
    
        <section class="page-content-area">
            <div class="container">
                <div class="row g-3"> {{-- g-3 = gap --}}
                    <div class="col-md-10 mx-auto">
                        <div class="row">
                            @foreach ($exhibitors as $exhibitor)
                                <div class="col-6 col-md-2 text-center " >
                                    <a href="{{ $exhibitor->link ?? 'javascript:void(0)' }}">
                                        <img class="custom-img border shadow-sm"
                                            src="{{ $exhibitor->image->getUrl() }}"
                                            alt="{{ $exhibitor->title }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
