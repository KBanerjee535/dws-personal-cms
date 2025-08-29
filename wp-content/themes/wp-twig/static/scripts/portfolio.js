"use strict";

gsap.to(".testimonial .client-dp", {
  opacity: 0,
  xPercent: -100,
  rotation: -180,
});
gsap.to(".testimonial .client-says", {
  opacity: 0,
  yPercent: -100,
});
gsap.to(".testimonial .client-name", {
  opacity: 0,
  yPercent: 100,
});
gsap.to(".testimonial .client-desig", {
  opacity: 0,
  yPercent: 100,
});


jQuery(window).on('load', function () {
  if (jQuery(window).width() > 1199) {
    //banner title -  bottom to top
    gsap.fromTo(".portfolio-banner .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".portfolio-banner .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    //banner image -  left to right
    gsap.fromTo(".portfolio-banner img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });

  }

  var bannerSwiper = new Swiper('.spc-content-wraper .swiper-container', {
    lazy: true,
    slidesPerView: 1,
    autoplay: {
      delay: 10000,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    }
  });


  // for Testimonial

  gsap.to(".testimonial .client-dp", {
    opacity: 1,
    xPercent: 0,
    rotation: 0,
    stagger: 0.8,
    duration: 1,
    scrollTrigger: {
      trigger: ".testimonial .client-dp",
      start: "top center"
    },
  });
  gsap.to(".testimonial .client-says", {
    opacity: 1,
    yPercent: 0,
    duration: 0.3,
    delay: .5,
    stagger: 0.6,
    scrollTrigger: {
      trigger: ".testimonial .client-says",
    },
  });
  gsap.to(".testimonial .client-name", {
    opacity: 1,
    yPercent: 0,
    duration: 1.4,
    stagger: 0.8,
    scrollTrigger: {
      trigger: ".testimonial .client-name",
    },
  });
  gsap.to(".testimonial .client-desig", {
    opacity: 1,
    yPercent: 0,
    duration: 1.5,
    stagger: 0.8,
    scrollTrigger: {
      trigger: ".testimonial .client-desig",
      start: "top center"
    },
  });

  // Floating Testimony Watermark
  gsap.to(".bg-text-image", {
    yPercent: 100,
    ease: "none",
    scrollTrigger: {
      trigger: ".bg-text-image",
      scrub: true
    },
  });

  // Floating DWS Watermark
  gsap.to(".dws-watermark", {
    xPercent: -80,
    ease: "none",
    scrollTrigger: {
      trigger: ".dws-watermark",
      scrub: true
    },
  });

  // for avtar
  gsap.to(".popup-item ", {
    y: 100
  });

  gsap.to(".popup-item ", {
    opacity: 1,
    y: 0,
    stagger: 0.6,
    scrollTrigger: {
      trigger: ".popup-item",
    },
  });


});
