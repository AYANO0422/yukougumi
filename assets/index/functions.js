gsap.to("#approach .bgMatt", {
  width: "95%",
  scrollTrigger: {
    trigger: "#approach",
    start: "top center",
    end: "20% center",
    endTrigger: "#approach",
    // markers:true,
    scrub: true,
  },
});

jQuery(function ($) {
  $(".faqWrapper dt").on("click", function () {
    $(this).next().slideToggle(500);
    $(this).toggleClass("active"); //追加部分
  });
});

// Swiper
document.addEventListener("DOMContentLoaded", function () {
  const blogSlider = new Swiper(".blog__slider", {
    slidesPerView: 1.2,
    spaceBetween: 20,

    navigation: {
      prevEl: ".blog__prev",
      nextEl: ".blog__next",
    },

    breakpoints: {
      576: {
        slidesPerView: 1.8,
        spaceBetween: 24,
      },

      768: {
        slidesPerView: 2.3,
        spaceBetween: 30,
      },

      992: {
        slidesPerView: 3.2,
        spaceBetween: 40,
      },

      1200: {
        slidesPerView: 3.3,
        spaceBetween: 40,
      },

      1400: {
        slidesPerView: 3.4,
        spaceBetween: 40,
      },
    },
  });
});
