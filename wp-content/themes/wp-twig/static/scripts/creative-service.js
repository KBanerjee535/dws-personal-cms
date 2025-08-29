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



  if(jQuery(window).width() > 1200) {
    //banner image -  left to right
    gsap.fromTo(".portfolio-banner--poster img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });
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
    //social media heading text appearance
    gsap.fromTo(".creative-writing-services__header .title", {
      opacity: 0,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-creative-writing-services"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
    //'classified' watermark parallax
    gsap.to(".creative-writing-services .before-img", {
      yPercent: 20,
      ease: "none",
      scrollTrigger: {
        trigger: ".creative-writing-services",
        scrub: true
      },
    });
    //creative beneficial bulleting appearance
    gsap.fromTo(".service-benefit__list-item", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".service-benefit__list-item",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.2
      }
    });
    //pencil section blue ball floated
    gsap.to(".hiring-us__step-typo .floated-ball", {
      scrollTrigger: {
        trigger: ".hiring-us",
        start: 'top center',
      },
      y: -10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });

    gsap.fromTo(".why-choose-creative-writing__list-item", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".why-choose-creative-writing__list-item",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.2
      }
    });


  }
});