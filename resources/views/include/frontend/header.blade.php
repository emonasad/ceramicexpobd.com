<!-- Floating Facebook Messenger Button -->
<a href="https://m.me/ceramicexpobd" target="_blank"
   style="position: fixed;
          bottom: 20px;
          right: 20px;
          width: 52px;
          height: 52px;
          border-radius: 50%;
          background: linear-gradient(135deg, #0099FF, #A033FF, #FF0066);
          display: flex;
          align-items: center;
          justify-content: center;
          box-shadow: 0 4px 12px rgba(0,0,0,0.3);
          z-index: 9999;
          text-decoration: none;
          transition: transform 0.2s ease;">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="white">
        <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.908 1.438 5.506 3.688 7.199V22l3.374-1.853c.9.249 1.853.383 2.938.383 5.523 0 10-4.145 10-9.287C22 6.145 17.523 2 12 2zm1.007 12.508l-2.548-2.718-4.976 2.718 5.474-5.808 2.61 2.718 4.913-2.718-5.473 5.808z"/>
    </svg>
</a>


<header>
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-X47MFLXYFF"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-X47MFLXYFF');
</script>
            <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NPZK26Z9');</script>
<!-- End Google Tag Manager -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarCEBD">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="menu-item {{ request()->is('/') ? 'current-menu-item active' : '' }}">
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="menu-item menu-item-has-children">
                        <a href="#">Event</a>
                        <ul class="sub-menu">
                            @php
                                $event = \App\Models\EventModel::get();
                            @endphp
                            @foreach ($event as $item)
                                <li class="menu-item">
                                    <a href="{{ route('front.event', $item->slug) }}">{{ $item->title }}</a>
                                </li>
                            @endforeach
                            <li class="menu-item">
                                <a href="{{ route('front.partnersAndAssociates') }}">Partners And Associates</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2025') }}">Post-Event Report
                                    2025</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2022') }}">Post-Event Report
                                    2022</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2019') }}">Post-Event Report
                                    2019</a>
                            </li>
                             <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2017') }}">Post-Event Report
                                    2017</a>
                            </li>
                            <!--<li class="menu-item menu-item-has-children">-->
                                <!--<a href="#">Post Event</a>-->
                                <!--<ul class="sub-menu">-->

                                    @php
                                        $event = \App\Models\PostEvent::get();
                                    @endphp
                                    @foreach ($event as $item)
                                        <!--<li class="menu-item">-->
                                        <!--    <a-->
                                        <!--        href="{{ route('front.postEvent', $item->event_year) }}">{{ $item->event_year }}</a>-->
                                        <!--</li>-->
                                    @endforeach
                                <!--</ul>-->
                            <!--</li>-->
                        </ul>
                    </li>
                    <li class="menu-item menu-item-has-children ">
                        <a href="#">Exhibitors</a>
                        <ul class="sub-menu">
                            <!--<li class="menu-item menu-item-has-children ">-->
                            <!--    <a href="#">Exhibitor’s List</a>-->
                            <!--    <ul class="sub-menu">-->
                            <!--        <li class="menu-item"><a href="{{ route('exhibitors.local') }}">Local</a>-->
                            <!--        </li>-->
                            <!--        <li class="menu-item"><a href="{{ route('exhibitors.international') }}">Foreign</a>-->
                            <!--        </li>-->
                            <!--    </ul>-->
                            <!--</li>-->
                            <!--<li class="menu-item menu-item-has-children ">-->
                            <!--    <a href="#">Vendor List</a>-->
                            <!--    <ul class="sub-menu">-->
                            <!--        <li class="menu-item"><a href="{{ route('exhibitors.freightForwarding') }}">Freight Forwarding</a>-->
                            <!--        </li>-->
                            <!--        <li class="menu-item"><a href="{{ route('exhibitors.boothDesignLogistics') }}">Booth Design & Logistics</a>-->
                            <!--        </li>-->
                            <!--    </ul>-->
                            <!--</li>-->
                            <li class="menu-item menu-item-has-children ">
                                <a href="#">Floor Plan</a>
                                <ul class="sub-menu">
                                    @php
                                        $floorplan = \App\Models\Floorplan::get();
                                    @endphp
                                    @foreach ($floorplan as $item)
                                        <li class="menu-item">
                                            <a
                                                href="{{ route('front.floorPlan', $item->slug) }}">{{ $item->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.brochure') }}">Brochure</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.exhibitorManual') }}">Exhibitor Manual</a>
                            </li>
                            
                            <li class="menu-item menu-item-has-children">
                                <a href="{{ route('front.eventDirectory') }}">Event Directory</a>
                                <ul class="sub-menu">
                                    @php
                                        $eventDirectories = \App\Models\EventDirectory::select('event_year')
                                            ->where('category', 'event-directory')
                                            ->orderBy('event_year', 'desc')
                                            ->get();
                                    @endphp
                                    @foreach ($eventDirectories as $item)
                                        <li class="menu-item">
                                            <a
                                                href="{{ route('front.eventDirectory.year', $item->event_year) }}">{{ $item->event_year }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <!--<li class="menu-item">-->
                            <!--    <a href="{{ route('front.eventDirectory') }}">Event Directory</a>-->
                            <!--</li>-->
                        </ul>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('front.seminarTopic') }}">Seminar</a>
                        <!--<ul class="sub-menu">-->
                        <!--    <li class="menu-item"><a href="{{ route('front.seminarTopic') }}">Seminar Topic</a></li>-->
                        <!--    <li class="menu-item"><a href="{{ route('front.seminarSpeakers') }}">Seminar Guest and-->
                        <!--            Speakers</a></li>-->
                        <!--</ul>-->
                    </li>
                    <li class="menu-item {{ request()->is('venue-details') ? 'current-menu-item active' : '' }}"><a
                            href="{{ route('front.venueDetails') }}">Venue</a></li>
                    <li class="menu-item {{ request()->is('accommodation') ? 'current-menu-item active' : '' }}"><a
                            href="{{ route('front.accommodation') }}">Accommodation Partners </a></li>
                    {{-- <li class="menu-item menu-item-has-children">
                        <a href="#">News</a>
                        <ul class="sub-menu">
                            <li class="menu-item"><a href="{{ route('front.news', 'electronic-media') }}">Electronic
                                    Media</a></li>
                            <li class="menu-item"><a href="{{ route('front.news', 'print-media') }}">Print Media</a>
                            </li>
                        </ul>
                    </li> --}}
                    
                    
                    <li class="menu-item menu-item-has-children">
                        <a href="#">Gallery</a>
                        <ul class="sub-menu">
                            @php
                                $years = \App\Models\Gallery::years()
                                    ->orderBy('event_year', 'desc')
                                    ->get();
                            @endphp

                            @foreach ($years as $item)
                                <li class="menu-item">
                                    <a href="{{ route('front.gallery', $item->event_year) }}">
                                        {{ $item->event_year }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    
                 
                    <li class="menu-item {{ request()->is('contact') ? 'current-menu-item active' : '' }}"><a
                            href="{{ route('front.contact') }}">Contact</a></li>
                    <!--<li class="menu-item reg_menu {{ request()->is('registration') ? 'current-menu-item active' : '' }}">-->
                    <!--    <a href="{{ route('front.registration') }}">Registration</a>-->
                    <!--</li>-->
                     <li class="menu-item reg_menu {{ request()->is('registration') ? 'current-menu-item active' : '' }}">
                        <a href="{{route('front.registration')}}">Registration</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div class="offcanvas offcanvas-start expro-mobile-menu" tabindex="-1" id="offcanvasNavbar"
        aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img style="max-width: 50px;" src="{{ asset('assets/img/logo.png') }}" alt="logo">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="menu-item current-menu-item active">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="menu-item menu-item-has-children">
                    <a href="#">Event</a>
                    <ul class="sub-menu">
                        @php
                            $event = \App\Models\EventModel::get();
                        @endphp
                        @foreach ($event as $item)
                            <li class="menu-item">
                                <a href="{{ route('front.event', $item->slug) }}">{{ $item->title }}</a>
                            </li>
                        @endforeach
                        <li class="menu-item">
                            <a href="{{ route('front.partnersAndAssociates') }}">Partners And Associates</a>
                        </li>
                        <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2025') }}">Post-Event Report
                                    2025</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2022') }}">Post-Event Report
                                    2022</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2019') }}">Post-Event Report
                                    2019</a>
                            </li>
                             <li class="menu-item">
                                <a href="{{ route('front.postEvent', '2017') }}">Post-Event Report
                                    2017</a>
                            </li>
                        <!--<li class="menu-item menu-item-has-children">-->
                        <!--    <a href="#">Post Event</a>-->
                        <!--    <ul class="sub-menu">-->

                                @php
                                    $event = \App\Models\PostEvent::get();
                                @endphp
                                @foreach ($event as $item)
                                    <!--<li class="menu-item">-->
                                    <!--    <a-->
                                    <!--        href="{{ route('front.postEvent', $item->event_year) }}">{{ $item->event_year }}</a>-->
                                    <!--</li>-->
                                @endforeach
                        <!--    </ul>-->
                        <!--</li>-->
                    </ul>
                </li>
                <li class="menu-item menu-item-has-children ">
                    <a href="#">Exhibitors</a>
                    <ul class="sub-menu">
                        <li class="menu-item menu-item-has-children ">
                            <a href="#">Exhibitor’s List</a>
                            <ul class="sub-menu">
                                <li class="menu-item"><a href="{{ route('exhibitors.local') }}">Local</a>
                                </li>
                                <li class="menu-item"><a href="{{ route('exhibitors.international') }}">Foreign</a>
                                </li>
                            </ul>
                        </li>
                        
                        <li class="menu-item menu-item-has-children ">
                                <a href="#">Vendor List</a>
                                <ul class="sub-menu">
                                    <li class="menu-item"><a href="{{ route('exhibitors.freightForwarding') }}">Freight Forwarding</a>
                                    </li>
                                    <li class="menu-item"><a href="{{ route('exhibitors.boothDesignLogistics') }}">Booth Design & Logistics</a>
                                    </li>
                                </ul>
                            </li>
                        
                        <li class="menu-item menu-item-has-children ">
                            <a href="#">Floor Plan</a>
                            <ul class="sub-menu">
                                @php
                                    $floorplan = \App\Models\Floorplan::get();
                                @endphp
                                @foreach ($floorplan as $item)
                                    <li class="menu-item">
                                        <a href="{{ route('front.floorPlan', $item->slug) }}">{{ $item->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('front.brochure') }}">Brochure</a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('front.exhibitorManual') }}">Exhibitor Manual</a>
                        </li>
                        <!--<li class="menu-item">-->
                        <!--    <a href="{{ route('front.eventDirectory') }}">Event Directory</a>-->
                        <!--</li>-->
                        
                         <li class="menu-item menu-item-has-children">
                                <a href="{{ route('front.eventDirectory') }}">Event Directory</a>
                                <ul class="sub-menu">
                                    @php
                                        $eventDirectories = \App\Models\EventDirectory::select('event_year')
                                            ->where('category', 'event-directory')
                                            ->orderBy('event_year', 'desc')
                                            ->get();
                                    @endphp
                                    @foreach ($eventDirectories as $item)
                                        <li class="menu-item">
                                            <a
                                                href="{{ route('front.eventDirectory.year', $item->event_year) }}">{{ $item->event_year }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        
                    </ul>
                </li>
                <li class="menu-item menu-item-has-children ">
                    <a href="#">Seminar</a>
                    <ul class="sub-menu">
                        <li class="menu-item"><a href="{{ route('front.seminarTopic') }}">Seminar Topic</a></li>
                        <li class="menu-item"><a href="{{ route('front.seminarSpeakers') }}">Seminar Guest and
                                Speakers</a></li>
                    </ul>
                </li>
                <li class="menu-item "><a href="{{ route('front.venueDetails') }}">Venue</a></li>
                <li class="menu-item "><a href="{{ route('front.accommodation') }}">Accommodation Partners</a></li>
                {{-- <li class="menu-item menu-item-has-children">
                    <a href="#">News</a>
                    <ul class="sub-menu">
                        <li class="menu-item"><a href="{{ route('front.news', 'electronic-media') }}">Electronic
                                Media</a></li>
                        <li class="menu-item"><a href="{{ route('front.news', 'print-media') }}">Print Media</a>
                        </li>
                    </ul>
                </li> --}}
 
<li class="menu-item menu-item-has-children">
    <a href="#">Gallery</a>
    <ul class="sub-menu">
        @php
            $years = \App\Models\Gallery::select('event_year')
                        ->distinct()
                        ->orderBy('event_year', 'desc')
                        ->get();
        @endphp

        @foreach ($years as $item)
            <li class="menu-item">
                <a href="{{ route('front.gallery', $item->event_year) }}">
                    {{ $item->event_year }}
                </a>
            </li>
        @endforeach
    </ul>
</li>




                <li class="menu-item "><a href="{{ route('front.registration') }}">Registration</a></li>
                 <!--<li class="menu-item "><a href="https://ceb25.ceramicexpobd.com">Registration</a></li>-->
                <li class="menu-item "><a href="{{ route('front.contact') }}">Contact Us</a></li>
            </ul>
        </div>
    </div>
</header>
