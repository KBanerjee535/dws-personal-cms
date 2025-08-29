"use strict";

jQuery(window).on('load', function () {
  //home banner
  var bannerSwiper = new Swiper('.home-page-banner .swiper-container', {
    // Optional parameters
    lazy: true,
    slidesPerView: 1,
    autoplay: {
      delay: 10000,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    on: {
      init: function () {
        gsap.fromTo(".banner-title", {
          opacity: 0,
          y: 20
        }, {
          opacity: 1,
          y: 0,
          duration: 1,
          delay: 0.5
        });
        gsap.fromTo(".banner-desc", {
          opacity: 0,
          y: 20
        }, {
          opacity: 1,
          y: 0,
          duration: 1,
          delay: 1
        });
        gsap.fromTo(".banner-scene img", {
          opacity: 0,
          x: -20
        }, {
          opacity: 1,
          x: 0,
          duration: 1,
          delay: 1
        });
        gsap.fromTo(".banner-btn", {
          opacity: 0,
          y: 20
        }, {
          opacity: 1,
          y: 0,
          duration: 1,
          delay: 1.1
        });
      }
    }
  });


  //banner gsap animation
  if (jQuery(window).width() > 1199) {
    gsap.fromTo(".banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });
    gsap.fromTo(".banner-desc", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    gsap.fromTo(".banner-scene img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });
    gsap.fromTo(".banner-btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1.1
    });

    //home service - our service watermark floated
    gsap.set(".wp-block-lazyblock-home-service", {
      backgroundPosition: `100% 50%`,
    })
    gsap.to(".wp-block-lazyblock-home-service", {
      backgroundPosition: `100% 100%`,
      ease: "none",
      scrollTrigger: {
        trigger: ".home-service-stat-wrapper",
        start: "top top",
        end: "bottom top",
        scrub: true
      }
    });

    //why choose us watermark floated
    gsap.to(".chooseus-wrapper__before", {
      yPercent: 100,
      ease: "none",
      scrollTrigger: {
        trigger: ".chooseus_and_registered--wrapper",
        scrub: true
      },
    });

    //portfolio watermark floated
    gsap.to(".company-wrapper__before", {
      yPercent: 100,
      ease: "none",
      scrollTrigger: {
        trigger: ".prominant_and_package--wrapper",
        scrub: true
      },
    });

    //package watermark floated
    gsap.to(".choose_a_package--before", {
      yPercent: 100,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-choose-package",
        scrub: true
      },
    });

    //how it works watermark text floated
    gsap.to(".row_top--before", {
      yPercent: 50,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-how-it-works",
        scrub: true
      },
    });

    //reach us watermark text floated
    gsap.to(".wp-block-wrapper__after", {
      yPercent: -50,
      ease: "none",
      scrollTrigger: {
        trigger: ".wp-block-lazyblock-project-guideline-section",
        scrub: true
      },
    });

    //5steps boxes floated
    gsap.to(".project_guideline--details", {
      scrollTrigger: {
        trigger: ".project_guideline--details",
        toggleActions: 'play pause resume reset '
      },
      x: -10,
      duration: 1,
      yoyo: true,
      repeat: -1,
      stagger: {
        each: 0.2
      }
    });

    //package boxes appearance floated
    gsap.fromTo(".choose_a_package--wrapper .card_cols", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".choose_a_package--wrapper",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.2
      }
    });


    //how it works numbering appearance
    gsap.fromTo(".how_it_works--card", {
      y: 20,
      opacity: .3
    }, {
      scrollTrigger: {
        trigger: ".how_it_works--card",
      },
      y: 0,
      opacity: 1,
      duration: 0.5,
      stagger: {
        each: 0.2
      }
    });

    //blue circle shape animated as floating
    gsap.to(".home-service .circle_3d1--wrapper", {
      scrollTrigger: {
        trigger: ".home-service .circle_3d1--wrapper",
        start: 'bottom bottom',
      },
      x: -10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1
    });

    //numbering counter
    gsap.to(".service-statistics .num", {
      scrollTrigger: {
        trigger: ".service-statistics",
        start: "top center",
        end: "bottom center"
      },
      duration: 1,
      //onEnter: CountUp,
      stagger: {
        each: 0.2
      }
    })
  }
});

// for Testimonial
var clientSwiper = new Swiper('.spc-content-wraper .swiper-container', {
  lazy: true,
  loop: true,
  slidesPerView: 1,
  autoplay: {
    delay: 5000,
  }
});


// Map image lazy load
if (!!window.IntersectionObserver) {
  let observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        var els = document.querySelectorAll('.map_and_flag--wrapper image');
        els.forEach(image => {
          image.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', image.dataset.href);
        });
        observer.unobserve(entry.target);
      }
    });
  }, { rootMargin: "0px 0px -200px 0px" });
  document.querySelectorAll('.map_and_flag--wrapper').forEach(el => { observer.observe(el) });
} else {
  console.log('map will not work!');
}


function animateValue(obj, start, end, duration) {
  let startTimestamp = null;
  const step = (timestamp) => {
    if (!startTimestamp) startTimestamp = timestamp;
    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
    obj.innerHTML = Math.floor(progress * (end - start) + start);
    if (progress < 1) {
      window.requestAnimationFrame(step);
    }
  };
  window.requestAnimationFrame(step);
}


