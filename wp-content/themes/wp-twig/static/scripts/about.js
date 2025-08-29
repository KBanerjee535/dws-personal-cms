"use strict";

function loadFont() {
  WebFont.load({
    google: {
      families: ['Montserrat:800']
    }
  });
}

jQuery(window).on('load', function () {

  var bannerSwiper = new Swiper('.about-testimonial .swiper-container', {
    lazy: true,
    slidesPerView: 1,
    autoplay: {
      delay: 10000,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    on: {
      init: function () {
        gsap.fromTo(".author-pic", {
          opacity: 0,
          y: 20
        }, {
          opacity: 1,
          y: 0,
          duration: 1,
          delay: 0.5
        });
        gsap.fromTo(".content-desc", {
          opacity: 0,
          y: 20
        }, {
          opacity: 1,
          y: 0,
          duration: 1,
          delay: 1
        });
        gsap.fromTo(".author-details", {
          opacity: 0,
          x: -20
        }, {
          opacity: 1,
          x: 0,
          duration: 1,
          delay: 1
        });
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
    //banner title -  bottom to top
    gsap.fromTo(".about-banner .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".about-banner .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    //banner image -  left to right
    gsap.fromTo(".about-banner img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });

  }
});