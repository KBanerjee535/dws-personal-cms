"use strict";

jQuery(document).ready(function ($) {
  // Adding browser class in html
  var browserName =
    bowser.name.toLowerCase() +
    " " +
    bowser.name.toLowerCase() +
    bowser.version.split(".")[0];
  $("html").addClass(browserName);
  console.log(browserName);

  $(".navbar-toggler").on("click", function () {
    $(this).toggleClass("isClicked");
    $(this).next(".navbar-collapse").toggleClass("expand");
    $("body").toggleClass("noX");
  });
  $(".search-btn").on("click", function (e) {
    $(this).searchBox("open");
    e.preventDefault();
  });

  $(".search-box .close").on("click", function () {
    $(this).searchBox("close");
  });

  // Toggle Caret Icon
  if ($(window).width() < 991) {
    $(".menu-item-has-children > a").after("<span class='arrow'></span>");
    $(".arrow").on("click", function () {
      $(this).toggleClass("arrow-open");
      $(this).siblings("ul").slideToggle("slow");
    });
  }

  //blog search widget
  if ($(".widget_search").length) {
    $(".widget_search .searchform input[type='text']").attr(
      "placeholder",
      "Search"
    );
  }

  //post image url add
  if ($(".post-image").length) {
    $(".blog-content__wrapper .post-image").on("click", function () {
      var post_url = $(this).attr("data-url");
      window.location = post_url;
    });
  }

  // Conditionaly show/hide swiper navigation of about

  if ($(".about-testimonial .swiper-slide").length == 1) {
    $(".about-testimonial .navigation-wraper").hide();
  } else {
    $(".about-testimonial .navigation-wraper").show();
  }

  // Conditionaly admin enable/disable for sticky nav
  if (jQuery("#wpadminbar").length) {
    jQuery(".sticky_header").addClass("admin-enable");
  } else {
    jQuery(".sticky_header").removeClass("admin-enable");
  }

  $(".post-comment-button").on("click", function (e) {
    if (grecaptcha.getResponse() == "") {
      e.preventDefault();
      alert("Please fill up the reCAPTCHA to proceed!");
    }
  });
  $(".wpcf7-submit").on("click", function (e) {
    if (grecaptcha.getResponse() == "") {
      $(".wpcf7-form").removeClass("init");
      $(".wpcf7-response-output").append(
        '<ul class="wpcf7-not-valid-tip" role="alert"><li><strong>Error:</strong> Please fill up the reCAPTCHA to proceed! </li></ul>'
      );
      return false;
    }
  });

  // FAQ Block Toggle
  if (jQuery(".faq-block-list .list-title").length) {
    $(".faq-block-list .list-title").on("click", function () {
      $(this).next().slideToggle();
      $(this).toggleClass("isClicked");
    });
  }
});

// Back to top
function scrollToTop() {
  window.scrollTo(0, 0);
}

// Back to top Show/Hide
jQuery(window).on("scroll", function () {
  let scroll = jQuery(window).scrollTop();
  if (scroll >= 500) {
    jQuery(".back-to-top").addClass("show");
  } else {
    jQuery(".back-to-top").removeClass("show");
  }

  // Sticky nav
  if (jQuery(window).scrollTop() >= 300) {
    jQuery(".sticky_header").addClass("fixed-header");
  } else {
    jQuery(".sticky_header").removeClass("fixed-header");
  }
});

// Counter js
function inVisible(element) {
  var WindowTop = jQuery(window).scrollTop();
  var WindowBottom = WindowTop + jQuery(window).height();
  var ElementTop = element.offset().top;
  var ElementBottom = ElementTop + element.height();
  if (ElementBottom <= WindowBottom && ElementTop >= WindowTop)
    animate(element);
}

function animate(element) {
  if (!element.hasClass("ms-animated")) {
    var maxval = element.data("max");
    var html = element.html();
    element.addClass("ms-animated");
    jQuery({
      countNum: element.html(),
    }).animate(
      {
        countNum: maxval,
      },
      {
        duration: 3000,
        easing: "linear",
        step: function () {
          element.html(Math.floor(this.countNum) + html);
        },
        complete: function () {
          element.html(this.countNum + html);
        },
      }
    );
  }
}
jQuery(function ($) {
  $(window).scroll(function () {
    $(".num-counter[data-max]").each(function () {
      inVisible($(this));
    });
  });
});

function excuteLoad() {
  new LazyLoad({
    elements_selector: ".lazy",
  });

  WebFont.load({
    google: {
      families: [
        "Roboto:300,400,500,700&display=swap",
        "Rubik:700&display=swap",
        "Montserrat:800&display=swap",
        "Poppins:600,700,900&display=swap",
      ],
    },
  });
}

jQuery(window).on("load", function () {
  if (window.innerWidth < 1024) {
    setTimeout(() => {
      excuteLoad();
    }, 3000);
  } else {
    excuteLoad();
  }
  //home image swiper slider
  if (jQuery(".home-industry__slider").length) {
    new Swiper(".home-industry__slider .image-gallery", {
      lazy: true,
      slidesPerView: 6,
      spaceBetween: 20,
      autoplay: {
        delay: 1,
      },
      speed: 2000,
      loop: true,
      breakpoints: {
        567: {
          slidesPerView: 2,
        },
        767: {
          slidesPerView: 3,
        },
        992: {
          slidesPerView: 4,
        },
        1200: {
          slidesPerView: 5,
        },
      },
    });
  }
});

// Image animation
if (window.innerWidth > 1024) {
  var images = document.querySelectorAll(".image-animation img.lazy");
  images.forEach(function (item) {
    gsap.fromTo(
      item,
      {
        opacity: 0,
        y: 20,
      },
      {
        scrollTrigger: {
          trigger: item,
          start: "top bottom",
          // markers: true
        },
        opacity: 1,
        y: 0,
        duration: 1,
        delay: 1,
      }
    );
  });
}
//watermark overlay text parallax animation
if (window.innerWidth > 1200) {
  var watermark_overlay = document.querySelectorAll(
    ".watermark-animation .before-image img.lazy"
  );
  watermark_overlay.forEach(function (item) {
    gsap.to(item, {
      yPercent: 10,
      ease: "none",
      scrollTrigger: {
        trigger: item,
        scrub: true,
      },
    });
  });
  var watermark_overlay1 = document.querySelectorAll(
    ".watermark-animation .after-image img.lazy"
  );
  watermark_overlay1.forEach(function (item) {
    gsap.to(item, {
      yPercent: 10,
      ease: "none",
      scrollTrigger: {
        trigger: item,
        scrub: true,
      },
    });
  });
}
//blue circle bounce animation
if (window.innerWidth > 1200) {
  var blue_circle = document.querySelectorAll(
    ".circle-animation .circle_3d img.lazy"
  );
  blue_circle.forEach(function (item) {
    gsap.to(item, {
      scrollTrigger: {
        trigger: item,
        start: "bottom bottom",
      },
      y: -10,
      repeat: -1,
      yoyo: true,
      duration: 1,
      delay: 1,
    });
  });
}
