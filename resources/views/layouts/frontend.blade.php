<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NPZK26Z9');</script>
<!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <link rel="icon" href="https://ceramicexpobd.com/assets/img/favicon.png" type="image/png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ceramic Expo Bangladesh</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('css')
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NPZK26Z9"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    @include('include.frontend.header')
    @yield('content')
    @include('include.frontend.footer')


    <script src="{{ asset('assets/js/bundle.js') }}"></script>
    <script src="{{ asset('assets/js/countdown.js') }}"></script>
    <script src="{{ asset('assets/js/custom-script.js') }}"></script>
    @stack('scripts')
    
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        var messageSwiper = new Swiper(".message-slider", {
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const iframe = document.getElementById("landingVideo");
            const playerSrc = iframe.getAttribute("src");

            // Intersection Observer
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // autoplay যোগ করি
                        iframe.src = playerSrc + "&autoplay=1";
                        observer.unobserve(iframe); // একবারই চালু করবে
                    }
                });
            }, {
                threshold: 0.5
            }); // ৫০% visible হলে autoplay

            observer.observe(iframe);
        });
    </script>

    <script>
        var swiper = new Swiper(".international-associated-slider", {
            loop: true, // infinite loop
            slidesPerView: 4, // কতগুলো slide একসাথে দেখাবেন
            spaceBetween: 20, // slide gap
            pagination: {
                el: ".swiper-pagination", // dot container
                clickable: true, // dot এ ক্লিক করা যাবে
            },
        });
    </script>

    <style>
        /* Pagination background + padding */
        .swiper-pagination {
            margin-top: 20px;
        }

        /* Dot (bullet) */
        .swiper-pagination-bullet {
            background: #999;
            /* inactive color */
            opacity: 0.6;
            width: 6px;
            height: 6px;
            margin: 0 6px !important;
        }

        /* Active dot */
        .swiper-pagination-bullet-active {
            background: #d71f3e;
            /* active color */
            opacity: 1;
            transform: scale(1.2);
        }
        
        .swiper-button-next, .swiper-button-prev {
   
   
    color: red!important;
}
        
    </style>
</body>

</html>
