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



  if (jQuery(window).width() > 1200) {
    //banner title -  bottom to top
    gsap.fromTo(".article-writting-banner .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".article-writting-banner .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    //banner image -  left to right
    gsap.fromTo(".article-writting-banner img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });


    //article writting service list -  bottom to top
    gsap.fromTo(".wp-block-lazyblock-article-writting-service .service-list", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-article-writting-service"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });

    //DWS logo - parallax effect
    gsap.to(".wp-block-lazyblock-article-seo-voice-service .content-header img", {
      yPercent: 50,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-article-seo-voice-service",
        scrub: true
      },
    });

    //article stair-box appearance -  bottom to top
    gsap.fromTo(".wp-block-lazyblock-article-staircase .stair-content", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-article-staircase "
      },
      opacity: 1,
      y: 0,
      duration: 1,
      stagger: {
        each: 0.4
      }
    });

    //article task-box appearance -  bottom to top
    gsap.fromTo(".wp-block-lazyblock-article-thinking-task .task-box", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-article-thinking-task "
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });

    //blue circle shape animated as floating
    gsap.to(".wp-block-lazyblock-article-thinking-task .circle", {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-article-thinking-task .circle",
        start: 'bottom bottom',
      },
      y: -10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });
  }
});