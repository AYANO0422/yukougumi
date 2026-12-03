//INVIEW

function inview() {
  jQuery(function () {
    jQuery(window).on("load scroll resize", function ($) {
      var windowHeight = jQuery(window).innerHeight(),
        topWindow = jQuery(window).scrollTop();

      jQuery(".inview").each(function () {
        let objectPosition = jQuery(this).offset().top;
        let inveiwAnime = jQuery(this).data("inview-anime");
        let inveiwAnimeDelay = jQuery(this).data("inview-anime-delay");
        if (topWindow > objectPosition - windowHeight + 80) {
          jQuery(this).addClass("animated " + inveiwAnime);
          jQuery(this).css({
            "animation-delay": inveiwAnimeDelay,
          });
        }
      });
    });
  });
}
jQuery(document).ready(function () {
  var windowHeight = jQuery(window).innerHeight(),
    topWindow = jQuery(window).scrollTop();

  jQuery(".inview").each(function () {
    let objectPosition = jQuery(this).offset().top;
    let inveiwAnime = jQuery(this).data("inview-anime");
    let inveiwAnimeDelay = jQuery(this).data("inview-anime-delay");
    if (topWindow > objectPosition - windowHeight + 80) {
      jQuery(this).addClass("animated " + inveiwAnime);
      jQuery(this).css({
        "animation-delay": inveiwAnimeDelay,
      });
    }
  });

  inview();
});

//smooth scroll top
jQuery(function () {
  jQuery("a[href^='#']").click(function () {
    var speed = 500;
    var href = jQuery(this).attr("href");
    var target = jQuery(href == "#" || href == "" ? "html" : href);
    var position = target.offset().top;
    jQuery("body,html").animate({ scrollTop: position }, speed, "swing");
    return false;
  });
});

//NAV SCROLL fix
jQuery(function ($) {
  let mainNav = $("#main-nav"),
    mainNavHeight = jQuery("#main-nav").innerHeight();
  heroHeadHeight = jQuery("#heroHead").innerHeight();

  function navbarScrolled() {
    if ($(window).scrollTop() > heroHeadHeight - mainNavHeight / 2) {
      mainNav.addClass("scrolled");
    } else {
      mainNav.removeClass("scrolled");
    }
  }
  navbarScrolled();
  $(window).on("scroll resize", function () {
    navbarScrolled();
  });
});

const setFillHeight = () => {
  const vh = window.innerHeight * 0.01;
  document.documentElement.style.setProperty("--vh", `${vh}px`);
};

let vw = window.innerWidth;

window.addEventListener("resize", () => {
  // 画面の横幅のサイズ変動があった時のみ高さを再計算する
  vw = window.innerWidth;
  setFillHeight();
});

// 初期化
setFillHeight();

function checkContainerLeft() {
  var container_ml = jQuery("#footerContainer").css("margin-left");
  jQuery(".container-fluid-l-auto").css({
    "margin-left": container_ml,
    width: "calc(100% - " + container_ml + ")",
    "padding-left": "0.75rem",
  });
}
function checkContainerRight() {
  var container_mr = jQuery("#footerContainer").css("margin-right");
  jQuery(".container-fluid-r-auto").css({
    "margin-right": container_mr,
    width: "calc(100% - " + container_mr + ")",
    "padding-right": "0.75rem",
  });
}
jQuery(window).on("load resize", function () {
  checkContainerLeft();
  checkContainerRight();
});

// GNAV
jQuery("#wrapper-navbar .togglerWrapper").on("click", function () {
  jQuery("#wrapper-navbar .togglerWrapper, #modalMenu, #main-nav").toggleClass(
    "active"
  );

  jQuery("html").toggleClass("scroll-prevent");
});

jQuery(function ($) {
  /*
   * SP Menu
   */

  $(".menuToggler").on("click", function () {
    $("#main-nav").toggleClass("menu-open");
  });

  /*
   * SP Sub Menu
   */

  $(".modalMenuWrapper .submenuToggle").on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();

    const $parent = $(this).closest(".has-submenu");

    $parent.toggleClass("is-open");
  });

  /*
   * SP Menu Link Click
   */

  $(".modalMenuWrapper a").on("click", function () {
    const $parent = $(this).closest(".has-submenu");

    /*
     * 子メニューを持たないリンクなら
     * メニューを閉じる
     */

    if (!$parent.length) {
      $("#main-nav").removeClass("menu-open");
    }
  });

  /*
   * Resize
   */

  $(window).on("resize", function () {
    if ($(window).width() > 991) {
      $("#main-nav").removeClass("menu-open");
      $(".modalMenuWrapper .has-submenu").removeClass("is-open");
    }
  });
});

/*
 * Youtube modal
 */
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("youtubeModal");
  const modalBtn = document.querySelector(".youtubeModalBtn");
  const modalClose = document.querySelector(".youtubeModalClose");
  const modalOverlay = document.querySelector(".youtubeModalOverlay");
  const iframe = modal.querySelector("iframe");

  // YouTube動画IDを取得
  function getYoutubeId(url) {
    const match = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&?/]+)/);

    return match ? match[1] : null;
  }

  // MOVIEボタンをクリック
  modalBtn.addEventListener("click", function () {
    const youtubeUrl = this.dataset.youtube;
    const videoId = getYoutubeId(youtubeUrl);

    if (!videoId) {
      return;
    }

    iframe.src =
      "https://www.youtube.com/embed/" + videoId + "?autoplay=1&rel=0";

    modal.classList.add("is-open");
    document.body.classList.add("modal-open");
  });

  // モーダルを閉じる
  function closeYoutubeModal() {
    modal.classList.remove("is-open");
    document.body.classList.remove("modal-open");

    // 動画を停止
    iframe.src = "";
  }

  // ×ボタン
  modalClose.addEventListener("click", function () {
    closeYoutubeModal();
  });

  // 黒い背景をクリック
  modalOverlay.addEventListener("click", function () {
    closeYoutubeModal();
  });

  // ESCキーで閉じる
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modal.classList.contains("is-open")) {
      closeYoutubeModal();
    }
  });
});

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
