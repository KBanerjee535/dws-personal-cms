jQuery(document).ready(function () {
  var swiper = new Swiper('.real-stories-real-customers__list .swiper-container', {
    slidesPerView: 4,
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
      320: {
        slidesPerView: 1,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 3,
      },
      992: {
        slidesPerView: 4,
      }
    }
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

  // for avtar
  gsap.to(".avater ", {
    y: 100
  });

  gsap.to(".avater ", {
    opacity: 1,
    y: 0,
    stagger: 0.6,
    scrollTrigger: {
      trigger: ".avater",
    },
  });
});