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
    //website content heading text - bottom to top
    gsap.fromTo(".content-writing__header--box .section-title", {
      opacity: 0,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-website-content-writing-service"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
    //website content text - parallax effect
    gsap.to(".content-writing__slider--text", {
      yPercent: 20,
      ease: "none",
      scrollTrigger: {
        trigger: ".content-writing",
        scrub: true
      },
    });
    //speak itself box appearance
    // gsap.fromTo(".speak-itself__website-speak--item", {
    //   y: 20,
    //   opacity: .3
    // }, {
    //   scrollTrigger: {
    //     trigger: ".speak-itself__website-speak",
    //   },
    //   y: 0,
    //   opacity: 1,
    //   duration: 0.5,
    //   stagger: {
    //     each: 0.2
    //   }
    // });
    //DWS desktop - Dws text parallax
    gsap.set(".provide__image", {
      backgroundPosition: `100% -10%`,
    })
    gsap.to(".provide__image", {
      backgroundPosition: `100% 60%`,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-website-provide-section",
        scrub: true
      }
    });
    //provide column box appearance
    // gsap.fromTo(".provide__content--provides-column__provide-item", {
    //   y: 30,
    //   opacity: .1
    // }, {
    //   scrollTrigger: {
    //     trigger: ".wp-block-lazyblock-website-provide-section",
    //   },
    //   y: 0,
    //   opacity: 1,
    //   duration: 0.5,
    //   stagger: {
    //     each: 0.2
    //   }
    // });
    //choose us column box - appearance
    // gsap.fromTo(".choose-us__column--item", {
    //   y: 30,
    //   opacity: .1
    // }, {
    //   scrollTrigger: {
    //     trigger: ".choose-us__column",
    //   },
    //   y: 0,
    //   opacity: 1,
    //   duration: 0.5,
    //   stagger: {
    //     each: 0.2
    //   }
    // });
    //home content section dws logo parallax
    // gsap.set(".home-content__main--image", {
    //   backgroundPosition: `0 -10%`,
    // })
    // gsap.to(".home-content__main--image", {
    //   backgroundPosition: `0 50%`,
    //   ease: "none",
    //   scrollTrigger: {
    //     trigger: ".home-content",
    //     scrub: true
    //   }
    // });
    //agency box-item appearance
    // gsap.fromTo(".agency__column--item", {
    //   y: 30,
    //   opacity: .1
    // }, {
    //   scrollTrigger: {
    //     trigger: ".agency__column",
    //   },
    //   y: 0,
    //   opacity: 1,
    //   duration: 0.5,
    //   stagger: {
    //     each: 0.2
    //   }
    // });
    //home content blue watermark parallax effect
    gsap.to(".home-content .circle_3d", {
      scrollTrigger: {
        trigger: ".home-content .circle_3d",
        start: 'bottom bottom',
      },
      y: 10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });
  }
});