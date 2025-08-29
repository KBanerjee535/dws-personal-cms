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

  var swiper = new Swiper('.location-senegal  .real-stories-real-customers__list .swiper-container', {
    slidesPerView: 4,
    spaceBetween: 30,
    loop: true,
    lazy: {
      loadPrevNext: true,
    },
    breakpoints: {
      520: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      }
    }
  });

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
    //article writting service list -  bottom to top
    gsap.fromTo(".check-out-our-services-image--item", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".check-out-our-services-image--item"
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
    gsap.to(".check-out-our-services-image--watermark", {
      yPercent: -50,
      ease: "none",
      scrollTrigger: {
        trigger: ".check-out-our-services-image--watermark",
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

    // Floating DWS Watermark
    gsap.to(".company-wrapper__after", {
      xPercent: -30,
      ease: "none",
      scrollTrigger: {
        trigger: ".company-wrapper__after",
        scrub: true
      },
    });
  }

  //faq toggler
  if(jQuery(".faqs-list .list-title").length) {
    jQuery(".faqs-list .list-title").on("click", function(){
      jQuery(this).next().slideToggle();
      jQuery(this).toggleClass("isClicked");
    });
  }

});