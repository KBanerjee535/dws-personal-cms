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
    //social media heading text appearance
    gsap.fromTo(".media-content .heading", {
      opacity: 0,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-media-post-content"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
    //instagram watermark parallax
    gsap.to(".media-content .before-img", {
      yPercent: -20,
      ease: "none",
      scrollTrigger: {
        trigger: ".media-content",
        scrub: true
      },
    });
    //facebook watermark parallax
    gsap.to(".fb-post-writing .before-image", {
      yPercent: -20,
      ease: "none",
      scrollTrigger: {
        trigger: ".fb-post-writing",
        scrub: true
      },
    });
    //blue ball floated
    gsap.to(".social-need .before-image", {
      scrollTrigger: {
        trigger: ".wp-block-group media-post-group",
        start: 'top center',
      },
      y: 10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });
  }
});