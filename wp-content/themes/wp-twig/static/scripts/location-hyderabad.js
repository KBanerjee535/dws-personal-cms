"use strict";

function loadFont() {
  WebFont.load({
    google: {
      families: ['Montserrat:800']
    }
  });
}

jQuery(window).on('load', function () {

  if (window.innerWidth < 1024) {
    setTimeout(() => {
      loadFont()
    }, 3000)
  } else {
    loadFont();
  }
  var swiper = new Swiper('.client-says__v3 .swiper-container', {
    slidesPerView: 1,
    // autoplay: {
    //   delay: 5000
    // },
    pagination: {
      el: '.swiper-pagination',
      type: 'bullets',
    },
  });

  var swiper = new Swiper('.location-hyderabad  .real-stories-real-customers__list .swiper-container', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    breakpoints: {
      320: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 3,
      }
    }
  });

  if (jQuery(window).width() > 1199) {
    //banner image -  left to right
    gsap.fromTo(".banner-img img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });
    //banner title -  bottom to top
    gsap.fromTo(".banner-content .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".banner-content .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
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