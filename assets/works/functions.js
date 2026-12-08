/*=============================================
=            WORKS GALLERY                    =
=============================================*/

document.addEventListener('DOMContentLoaded', function () {

    const mainSlider = document.querySelector('.worksMainSwiper');
    const thumbSlider = document.querySelector('.worksThumbSwiper');
  
    // スライダーがない場合は実行しない
    if (!mainSlider || typeof Swiper === 'undefined') {
      return;
    }
  
    const slideCount = mainSlider.querySelectorAll(
      '.swiper-slide'
    ).length;
  
    // 写真が1枚の場合はSwiperを実行しない
    if (slideCount <= 1) {
      return;
    }
  
    // サムネイルスライダー
    let worksThumbSwiper = null;
  
    if (thumbSlider) {
  
      worksThumbSwiper = new Swiper(thumbSlider, {
  
        slidesPerView: 3,
        spaceBetween: 8,
        freeMode: true,
        watchSlidesProgress: true,
        watchOverflow: true,
  
        breakpoints: {
  
          576: {
            slidesPerView: 4,
            spaceBetween: 10
          },
  
          768: {
            slidesPerView: 5,
            spaceBetween: 15
          },
  
          992: {
            slidesPerView: 6,
            spaceBetween: 15
          }
  
        }
  
      });
  
    }
  
    // メインスライダー
    const worksMainSwiper = new Swiper(mainSlider, {
  
      slidesPerView: 1,
      spaceBetween: 20,
  
      speed: window.matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches ? 0 : 600,
  
      loop: false,
      rewind: true,
  
      grabCursor: true,
      watchOverflow: true,
  
      keyboard: {
        enabled: true,
        onlyInViewport: true
      },
  
      navigation: {
        nextEl: '.worksSlide_next',
        prevEl: '.worksSlide_prev'
      },
  
      pagination: {
        el: '.worksSlide_pagination',
        clickable: true
      },
  
      thumbs: {
        swiper: worksThumbSwiper
      }
  
    });
  
  });
  
  /*=====  End of WORKS GALLERY  ======*/