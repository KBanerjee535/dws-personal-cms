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
    //'technical' text watermark parallax
    gsap.to(".technical-service__slide-text", {
      yPercent: 30,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-technical-writing-services",
        scrub: true
      },
    });
    //'product description' text watermark parallax
    gsap.to(".product__slide-image", {
      yPercent: -30,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-service-4-product-description",
        scrub: true
      },
    });
    //'writting' text watermark parallax
    gsap.to(".technical-writing__text", {
      yPercent: 10,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-importance-of-technical-writing",
        scrub: true
      },
    });
    //important two box appearance - bottom to top
    gsap.fromTo(".technical-writing__half--content-box", {
      y: 30,
      opacity: .1
    }, {
      scrollTrigger: {
        trigger: ".technical-writing__half--content-box",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.2
      }
    });
    //blue ball floated
    gsap.to(".product__ball-image", {
      scrollTrigger: {
        trigger: ".product__ball-image",
      },
      y: -10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });
    //technical content heading text - bottom to top
    gsap.fromTo(".technical-service__header--box h1", {
      opacity: 0,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-technical-writing-services"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
  }
});