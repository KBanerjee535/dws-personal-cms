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

  if (jQuery(window).width() > 1199) {

    //article writting service list -  bottom to top
    gsap.fromTo(".check-out-our-services--item", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".check-out-our-services--item"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });

    //watermark - parallax effect
    gsap.to(".check-out-our-services--watermark", {
      yPercent: -50,
      ease: "none",
      scrollTrigger: {
        trigger: ".check-out-our-services--watermark",
        scrub: true
      },
    });

    //Trusted by Industry leaders such as
    gsap.fromTo(".home-industry__slider .image-gallery img ", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".home-industry__slider .image-gallery img "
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