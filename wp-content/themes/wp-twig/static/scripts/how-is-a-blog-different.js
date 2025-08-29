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
    //article writting service list -  bottom to top
    gsap.fromTo(".article__list .article__list--content", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".article__list .article__list--content"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });

  }
});