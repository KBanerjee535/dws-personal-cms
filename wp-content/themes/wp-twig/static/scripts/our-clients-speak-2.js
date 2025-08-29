jQuery(document).ready(function () {
  var swiper = new Swiper('.our-clients-speak-2__list .swiper-container', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    lazy: {
      loadPrevNext: true,
    },
    // speed: 400,
    // autoplay: {
    //   delay: 5000,
    // },
    breakpoints: {

      576: {
        slidesPerView: 1,
      },
      992: {
        slidesPerView: 2,
      },
      1200: {
        slidesPerView: 3,
      }
    }
  });
});