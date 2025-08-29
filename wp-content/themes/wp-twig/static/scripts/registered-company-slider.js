jQuery(document).ready(function () {
  var swiper = new Swiper('.registered-company__list .swiper-container', {
    slidesPerView: 4,
    spaceBetween: 30,
    loop: true,
    autoplay: {
      delay: 1000
    },
    breakpoints: {
      360: {
        slidesPerView: 1,
        spaceBetween: 15
      },
      576: {
        slidesPerView: 2,
        spaceBetween: 15
      },
      768: {
        slidesPerView: 3,
        spaceBetween: 30
      },
      992: {
        slidesPerView: 4,
        spaceBetween: 40
      }
    }
  });
});