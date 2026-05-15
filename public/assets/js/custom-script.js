$(document).ready(function () {
    // $('.expro-mobile-menu .menu-item-has-children > a').click(function(event) {
    //     event.preventDefault();
    //     $(this).next('.sub-menu').toggleClass('show');
    // });
    $('.expro-mobile-menu .menu-item-has-children > a').click(function(event) {
        event.preventDefault();
        $(this).next('.sub-menu').slideToggle();
    });
  
    // JavaScript for adding 'active' class based on active route
    const currentLocation = window.location.href;
    $('.navbar-nav .nav-link').each(function () {
        if ($(this).attr('href') === currentLocation) {
            $(this).addClass('active');
        }
    });
    // 
    $('#announchModal').modal('show');

});


const homeSwiper = new Swiper(".home-banner-slider", {
    slidesPerView: 1,
    effect: "fade",
    autoplay: {
      disableOnInteraction: false,
      delay: 2500,
      pauseOnMouseEnter: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
  },
});

const internationalSwiper = new Swiper(".international-associated-slider", {
  slidesPerView: 1,
  spaceBetween: 30,
  loop: true,
  speed: 4000,
  navigation: false,
  autoplay: {
    disableOnInteraction: false,
    delay: 0, 
    pauseOnMouseEnter: false, 
  },
  breakpoints: {
      767: {
        slidesPerView: 1,
      },
      991: {
        slidesPerView: 2,
      },
      1024: {
          slidesPerView: 4,
      }
  },
});



document.querySelectorAll(".local-exhibitors-slider").forEach((sliderEl) => {
    const totalSlides = sliderEl.querySelectorAll(".swiper-slide").length;

    if (totalSlides <= 6) {
        sliderEl.classList.add("no-slider");

        const wrapper = sliderEl.querySelector(".swiper-wrapper");
        if (wrapper) {
            wrapper.style.transform = "none";
            wrapper.style.transitionDuration = "0ms";
            wrapper.style.transitionDelay = "0ms";
        }
        return;
    }

    new Swiper(sliderEl, {
        slidesPerView: 2,
        spaceBetween: 20,
        loop: true,
        speed: 4000,
        autoplay: {
            disableOnInteraction: false,
            delay: 0,
            pauseOnMouseEnter: false,
        },
        navigation: {
            nextEl: sliderEl.querySelector(".swiper-button-next"),
            prevEl: sliderEl.querySelector(".swiper-button-prev"),
        },
        breakpoints: {
            480: { slidesPerView: 2 },
            767: { slidesPerView: 4 },
            991: { slidesPerView: 6 },
            1024: { slidesPerView: 10 },
        },
    });
});


const internationalExSwiper = new Swiper(".international-exhibitors-slider", {
  slidesPerView: 2,
  spaceBetween: 10,
  loop: true,
  speed: 4000,
  navigation: false,
  autoplay: {
    disableOnInteraction: false,
    delay: 0,
    pauseOnMouseEnter: false,
  },
  breakpoints: {
      480: {
          slidesPerView: 2,
      },
      767: {
        slidesPerView: 4,
      },
      991: {
        slidesPerView: 6,
      },
      1024: {
          slidesPerView: 10,
      }
  },
});


const postEventSwiper = new Swiper(".single-slider", {
  slidesPerView: 1,
  effect: "fade",
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
},
});

// Gallery
Fancybox.bind('[data-fancybox="media-gallery"]');
// Single image
Fancybox.bind('[data-fancybox]');


$(document).ready(function() {

});