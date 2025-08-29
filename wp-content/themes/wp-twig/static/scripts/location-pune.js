"use strict";

function loadFont() {
  WebFont.load({
    google: {
      families: ['Montserrat:800']
    }
  });
}

jQuery(window).on('load', function () {

  var swiper = new Swiper('.location-pune .our-clients-speak-2__list .swiper-container', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    lazy: {
      loadPrevNext: true,
    },
    // speed: 400,
    // autoplay: {
    //   delay: 5000,
    // },
    breakpoints: {

      576: {
        slidesPerView: 1,
      },
      992: {
        slidesPerView: 2,
      },
      1200: {
        slidesPerView: 3,
      }
    }
  });

  if (window.innerWidth < 1024) {
    setTimeout(() => {
      loadFont()
    }, 3000)
  } else {
    loadFont();
  }

  if (jQuery(window).width() > 1199) {

    //article writting service list -  bottom to top
    gsap.fromTo(".check-out-our-services-image--item", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".check-out-our-services-image--item"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });

  }
});

//