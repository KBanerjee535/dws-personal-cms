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

    //client testimonial image floated
    gsap.to(".overlay-people .lazy", {
      scrollTrigger: {
        trigger: ".overlay-people",
        start: 'bottom bottom',
      },
      y: -20,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 0.5,
      ease: Power1.easeInOut,
      stagger: {
        each: 0.2
      }
    });
  }

  //faq toggler
  if(jQuery(".faqs-list .list-title").length) {
    jQuery(".faqs-list .list-title").on("click", function(){
      jQuery(this).next().slideToggle();
      jQuery(this).toggleClass("isClicked");
    });
  }
  //service block link page open
  if(jQuery(".check-out-service-l3 .list-item-box").length) {
    jQuery(".check-out-service-l3 .list-item-box").on("click", function() {
      var hrf = jQuery(this).data("url");
      window.location.href = hrf;
    })
  }
  // Client Testimonial 2 Columns
  var swiper = new Swiper('.two-column-testimonial .testimonials .swiper-container', {
    slidesPerView: 2,
    spaceBetween: 0,
    loop: true,
    lazy: {
      loadPrevNext: true,
    },
    breakpoints: {
      360: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      }
    }
  });
  
});