
const storySwiper = new Swiper(".storySwiper", {
  // Optional parameters
  speed: 800,
  slidesPerView: 1.4,
  spaceBetween: 10,
  // breakpoints: {
  //   556: {
  //     slidesPerView: 2.2,
  //     spaceBetween: 25,
  //   },
  //   768: {
  //     slidesPerView: 3.2,
  //     spaceBetween: 25,
  //   },
  //   1500: {
  //     slidesPerView: 3.8,
  //     spaceBetween: 25,
  //   },
  // },

  breakpoints: {
    556: {
      slidesPerView: 1.5,
      spaceBetween: 25,
    },
    768: {
      slidesPerView: 2.2,
      spaceBetween: 25,
    },
    1500: {
      slidesPerView: 2.5,
      spaceBetween: 25,
    },
  },


  freeMode: {
    enabled: true,
    sticky: true,
    momentumVelocityRatio: 0.02,
  },

  scrollbar: {
    el: '#story .swiper-scrollbar',
    draggable: true,
  },
  navigation: {
    nextEl: '#story .nextBtn',
    prevEl: '#story .prevBtn',
  },
});

