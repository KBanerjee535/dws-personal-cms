var swiper = new Swiper('.event-gallery', {
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
});

new Swiper('.swiper-year-container', {
  speed: 1000,
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  slidesPerView: 5,
  spaceBetween: 10,
  breakpoints: {
    375: {
      slidesPerView: 1,
    },
    480: {
      slidesPerView: 2,
    },
    767: {
      slidesPerView: 3,
    },
    1280: {
      slidesPerView: 4,
    },
  },
 });
 