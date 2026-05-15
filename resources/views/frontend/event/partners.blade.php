@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Partners And Associates</h1>
            </div>
        </section>
        <section class="page-content-area with-background-img">
            <div class="container">
                <div class="white-card bg-white">
                    <div class="white-card-title-wrap text-center">
                        <!--<h2 class="white-card-title mb-5">PARTNERS & ASSOCIATES</h2>-->
                        
                        <p>Coming Soon </p>

                        <div class="partners-list-wrap">
                            <div class="row">
                                <!--<div class="col-lg-4 col-md-12 mb-4 mb-md-0">-->
                                <!--    <h3 class="partner-heading text-uppercase text-center mb-4">ASSOCIATE PARTNERS</h3>-->

                                <!--    <ul class="partners-list mb-4">-->
                                <!--        @forelse ($associatePartners as $associatePartner)-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                @if (isset($associatePartner->image))-->
                                <!--                    <img src="{{ $associatePartner->image->getUrl() }}"-->
                                <!--                        alt="{{ $associatePartner->title ?? '' }}" class="img-fluid">-->
                                <!--                @endif-->
                                <!--            </li>-->
                                <!--        @empty-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                No data found!-->
                                <!--            </li>-->
                                <!--        @endforelse-->
                                <!--    </ul>-->
                                <!--</div>-->

                                <!--<div class="col-lg-6 col-md-12 mb-6 mb-md-0">-->
                                <!--    <h3 class="partner-heading text-uppercase text-center mb-4">INTERNATIONAL EVENT-->
                                <!--        PARTNER</h3>-->

                                <!--    <ul class="partners-list mb-4">-->
                                <!--        @forelse ($internationalEventPartner as $internationalEventPartner)-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                @if (isset($internationalEventPartner->image))-->
                                <!--                    <img src="{{ $internationalEventPartner->image->getUrl() }}"-->
                                <!--                        alt="{{ $internationalEventPartner->title ?? '' }}"-->
                                <!--                        class="img-fluid">-->
                                <!--                @endif-->
                                <!--            </li>-->
                                <!--        @empty-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                Coming Soon!-->
                                <!--            </li>-->
                                <!--        @endforelse-->
                                <!--    </ul>-->
                                <!--</div>-->
								
								
								   <!--<div class="col-lg-6 col-md-12 mb-6 mb-md-0">-->
           <!--                         <h3 class="partner-heading text-uppercase text-center mb-4">KNOWLEDGE PARTNERS</h3>-->

           <!--                         <ul class="partners-list mb-4">-->
           <!--                             @forelse ($knowledgePartners as $knowledgePartners)-->
           <!--                                 <li class="partner-logo-item">-->


           <!--                                     @if (isset($knowledgePartners->image))-->
           <!--                                         <img src="{{ $knowledgePartners->image->getUrl() }}"-->
           <!--                                             alt="{{ $knowledgePartners->title ?? '' }}" class="img-fluid">-->
           <!--                                     @endif-->
           <!--                                 </li>-->
           <!--                             @empty-->
           <!--                                 <li class="partner-logo-item">-->
           <!--                                    Coming Soon!-->
           <!--                                 </li>-->
           <!--                             @endforelse-->
           <!--                         </ul>-->
           <!--                     </div>-->
								
									</div>
								
								
								 <div class="row">
								 
                                <!--<div class="col-lg-8 col-md-12 mb-4 mb-md-0">-->
                                <!--    <h3 class="partner-heading text-uppercase text-center mb-4">SUPPORT PARTNERS</h3>-->

                                <!--    <ul class="partners-list mb-4">-->
                                <!--        @forelse ($supportPartners as $supportPartners)-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                @if (isset($supportPartners->image))-->
                                <!--                    <img src="{{ $supportPartners->image->getUrl() }}"-->
                                <!--                        alt="{{ $supportPartners->title ?? '' }}" class="img-fluid">-->
                                <!--                @endif-->
                                <!--            </li>-->
                                <!--        @empty-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                Coming Soon!-->
                                <!--            </li>-->
                                <!--        @endforelse-->
                                <!--    </ul>-->
                                <!--</div>-->

                               <!-- <div class="col-lg-4 col-md-12 mb-4 mb-md-0">
                                    <h3 class="partner-heading text-uppercase text-center mb-4">KNOWLEDGE PARTNERS</h3>

                                    <ul class="partners-list mb-4">
                                        @forelse ($knowledgePartners as $knowledgePartners)
                                            <li class="partner-logo-item">


                                                @if (isset($knowledgePartners->image))
                                                    <img src="{{ $knowledgePartners->image->getUrl() }}"
                                                        alt="{{ $knowledgePartners->title ?? '' }}" class="img-fluid">
                                                @endif
                                            </li>
                                        @empty
                                            <li class="partner-logo-item">
                                                No data found!
                                            </li>
                                        @endforelse
                                    </ul>
                                </div> -->

                                <!--<div class="col-lg-4 col-md-12 mb-4 mb-md-0">-->
                                <!--    <h3 class="partner-heading text-uppercase text-center mb-4">STRATEGIC PARTNER</h3>-->

                                <!--    <ul class="partners-list mb-4">-->
                                <!--        @forelse ($strategicPartner as $strategicPartner)-->
                                <!--            <li class="partner-logo-item">-->

                                <!--                @if (isset($strategicPartner->image))-->
                                <!--                    <img src="{{ $strategicPartner->image->getUrl() }}"-->
                                <!--                        alt="{{ $strategicPartner->title ?? '' }}" class="img-fluid">-->
                                <!--                @endif-->
                                <!--            </li>-->
                                <!--        @empty-->
                                <!--            <li class="partner-logo-item">-->
                                <!--                Coming Soon!-->
                                <!--            </li>-->
                                <!--        @endforelse-->
                                <!--    </ul>-->
                                <!--</div>-->
									</div>
									
								
         <!--                   <div class="row justify-content-center">-->
         <!--                       <div class="col-lg-4 col-md-12 mb-4 mb-md-0">-->
         <!--                           <h3 class="partner-heading text-uppercase text-center mb-4">HOSPITALITY PARTNERS-->
         <!--                           </h3>-->

         <!--                           <ul class="partners-list mb-4">-->
         <!--                               @forelse ($hospitalityPartners as $hospitalityPartners)-->
         <!--                                   <li class="partner-logo-item">-->

         <!--                                       @if (isset($hospitalityPartners->image))-->
         <!--                                           <img src="{{ $hospitalityPartners->image->getUrl() }}"-->
         <!--                                               alt="{{ $hospitalityPartners->title ?? '' }}" class="img-fluid">-->
         <!--                                       @endif-->
         <!--                                   </li>-->
         <!--                               @empty-->
         <!--                                   <li class="partner-logo-item">-->
         <!--                                      Coming Soon!-->
         <!--                                   </li>-->
         <!--                               @endforelse-->
         <!--                           </ul>-->
         <!--                       </div>-->

         <!--                       <div class="col-lg-4 col-md-12 mb-4 mb-md-0">-->
         <!--                           <h3 class="partner-heading text-uppercase text-center mb-4">FOOD PARTNER</h3>-->

         <!--                           <ul class="partners-list mb-4">-->
         <!--                               @forelse ($foodPartner as $foodPartner)-->
         <!--                                   <li class="partner-logo-item">-->

         <!--                                       @if (isset($foodPartner->image))-->
         <!--                                           <img src="{{ $foodPartner->image->getUrl() }}"-->
         <!--                                               alt="{{ $foodPartner->title ?? '' }}" class="img-fluid">-->
         <!--                                       @endif-->
         <!--                                   </li>-->
         <!--                               @empty-->
         <!--                                   <li class="partner-logo-item">-->
         <!--                                       Coming Soon!-->
         <!--                                   </li>-->
         <!--                               @endforelse-->
         <!--                           </ul>-->
         <!--                       </div>-->
								 <!--<div class="col-lg-4 col-md-12 mb-4 mb-md-0">-->
         <!--                           <h3 class="partner-heading text-uppercase text-center mb-4">OFFICIAL MAGAZINE</h3>-->

         <!--                           <ul class="partners-list mb-4">-->
         <!--                               @forelse ($officialMagazine as $officialMagazine)-->
         <!--                                   <li class="partner-logo-item">-->
         <!--                                       @if (isset($officialMagazine->image))-->
         <!--                                           <img src="{{ $officialMagazine->image->getUrl() }}"-->
         <!--                                               alt="{{ $officialMagazine->title ?? '' }}" class="img-fluid">-->
         <!--                                       @endif-->
         <!--                                   </li>-->
         <!--                               @empty-->
         <!--                                   <li class="partner-logo-item">-->
         <!--                                       Coming Soon!-->
         <!--                                   </li>-->
         <!--                               @endforelse-->
         <!--                           </ul>-->
         <!--                       </div>-->
                            
         <!--                   </div>-->
                            
							<!--<div class="row">-->
       <!--                         <div class="col-lg-12 col-md-12 mb-4 mb-md-0">-->
       <!--                             <h3 class="partner-heading text-uppercase d-inline-block mx-auto px-5 text-center mb-4">-->
       <!--                                 MEDIA PARTNERS</h3>-->

       <!--                             <ul class="partners-list mb-4">-->
       <!--                                 @forelse ($mediaPartners as $mediaPartners)-->
       <!--                                     <li class="partner-logo-item">-->
       <!--                                         @if (isset($mediaPartners->image))-->
       <!--                                             <img src="{{ $mediaPartners->image->getUrl() }}"-->
       <!--                                                 alt="{{ $mediaPartners->title ?? '' }}" class="img-fluid">-->
       <!--                                         @endif-->
       <!--                                     </li>-->
       <!--                                 @empty-->
       <!--                                     <li class="partner-logo-item">-->
       <!--                                         Coming Soon!-->
       <!--                                     </li>-->
       <!--                                 @endforelse-->
       <!--                             </ul>-->
       <!--                         </div>-->
       <!--                     </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
