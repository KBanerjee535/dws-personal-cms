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
    //Copywrite Service title - bottom to top animation
    gsap.fromTo(".copywriting__service--content .title", {
      opacity: 0,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".copywriting__service--content .title"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
    //copywrite matter box - appearance
    gsap.fromTo(".copywriting__matter--item", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".copywriting__matter--item",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.4
      }
    });
  }
});