jQuery(document).ready(function () {
  var galleryTop = new Swiper('.gallery-top .swiper-container', {
    // spaceBetween: 10,
    // loop: true,
    // loopedSlides: 4
  });
  var galleryThumbs = new Swiper('.gallery-thumbs .swiper-container', {
    spaceBetween: 40,
    centeredSlides: true,
    slidesPerView: 'auto',
    touchRatio: 0.2,
    slideToClickedSlide: true,
    // loop: true,
    // loopedSlides: 4,
    breakpoints: {
      320: {
        spaceBetween: 20
      },
      480: {
        spaceBetween: 30
      },
      640: {
        spaceBetween: 40
      }
    }
  });
  galleryTop.controller.control = galleryThumbs;
  galleryThumbs.controller.control = galleryTop;
});