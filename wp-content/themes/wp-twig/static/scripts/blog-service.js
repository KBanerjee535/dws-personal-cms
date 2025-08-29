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
    //how we can help box - appearance
    gsap.fromTo(".how-can-we-help__list-item", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".how-can-we-help__list-item",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.4
      }
    });
    //DWS watermark image parallax
    gsap.set(".website-blog__top--image", {
      backgroundPosition: `0 -10%`,
    })
    gsap.to(".website-blog__top--image", {
      backgroundPosition: `0 50%`,
      ease: "none",
      scrollTrigger: {
        trigger: ".home-content",
        scrub: true
      }
    });
    //blog service importanr box - appearance
    gsap.fromTo(".blog-service__important--box-item", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".blog-service__important--box-item",
      },
      y: 0,
      opacity: 1,
      duration: 1,
      stagger: {
        each: 0.4
      }
    });
  }
});