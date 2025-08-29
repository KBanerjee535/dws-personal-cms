jQuery(window).on('load', function () {
  if (jQuery(window).width() > 1199) {
    gsap.fromTo(".wp-block-lazyblock-about-banner .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".wp-block-lazyblock-about-banner .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    //banner image -  left to right
    gsap.fromTo(".wp-block-lazyblock-about-banner img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });

  }
});
